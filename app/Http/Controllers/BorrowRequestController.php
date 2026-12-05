<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use App\Models\BorrowRequestItem;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BorrowRequestController extends Controller
{
    /**
     * Show the borrow request form with available CCS laboratory equipment.
     */
    public function create(): View
    {
        $equipment = Equipment::with('category')
            ->orderBy('name')
            ->get();

        return view('borrow.create', compact('equipment'));
    }

    /**
     * Validate and persist a borrow request atomically inside a DB transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'borrower_name'        => ['required', 'string', 'max:255'],
                'student_no'           => ['required', 'string', 'max:50'],
                'email'                => ['required', 'email', 'max:255'],
                'purpose'              => ['required', 'string', 'min:5', 'max:2000'],
                'date_needed'          => ['required', 'date', 'after_or_equal:today'],
                'return_date'          => ['required', 'date', 'after_or_equal:date_needed'],
                'items'                => ['required', 'array', 'min:1'],
                'items.*.equipment_id' => ['required', 'integer', 'distinct', 'exists:equipment,id'],
                'items.*.quantity'     => ['required', 'integer', 'min:1'],
            ],
            [
                'items.required'                => 'Please select at least one equipment item to borrow.',
                'items.*.equipment_id.required' => 'Please choose an equipment item for each row.',
                'items.*.equipment_id.distinct' => 'Please select each equipment item only once (adjust quantity instead).',
                'items.*.equipment_id.exists'   => 'One of the selected equipment items does not exist.',
                'items.*.quantity.required'     => 'Please enter a quantity for each equipment item.',
                'items.*.quantity.min'          => 'Requested quantity must be at least 1.',
            ]
        );

        try {
            $borrowRequest = DB::transaction(function () use ($validated) {
                $requestedItems = collect($validated['items'])
                    ->sortBy('equipment_id')
                    ->values();

                $lockedEquipment = [];

                foreach ($requestedItems as $item) {
                    $equipment = Equipment::lockForUpdate()->findOrFail($item['equipment_id']);
                    $requestedQty = (int) $item['quantity'];

                    if ($equipment->quantity_on_hand < $requestedQty) {
                        throw new \RuntimeException(
                            "Insufficient stock for {$equipment->name}. Requested {$requestedQty}, but only {$equipment->quantity_on_hand} available."
                        );
                    }

                    $lockedEquipment[$equipment->id] = $equipment;
                }

                $referenceNo = $this->generateUniqueReferenceNo();

                $borrowRequest = BorrowRequest::create([
                    'reference_no'  => $referenceNo,
                    'borrower_name' => $validated['borrower_name'],
                    'student_no'    => $validated['student_no'],
                    'email'         => $validated['email'],
                    'purpose'       => $validated['purpose'],
                    'date_needed'   => $validated['date_needed'],
                    'return_date'   => $validated['return_date'],
                    'status'        => 'Pending',
                ]);

                foreach ($requestedItems as $item) {
                    $equipmentId = (int) $item['equipment_id'];
                    $requestedQty = (int) $item['quantity'];

                    BorrowRequestItem::create([
                        'borrow_request_id' => $borrowRequest->id,
                        'equipment_id'      => $equipmentId,
                        'quantity'          => $requestedQty,
                    ]);

                    $lockedEquipment[$equipmentId]->decrement('quantity_on_hand', $requestedQty);
                }

                return $borrowRequest;
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Unable to submit your borrow request right now. All changes were rolled back.');
        }

        session([
            'last_reference_no'  => $borrowRequest->reference_no,
            'last_borrower_name' => $borrowRequest->borrower_name,
        ]);

        return redirect()
            ->route('borrow.status', $borrowRequest->reference_no)
            ->with('success', "Borrow request submitted! Your reference number is {$borrowRequest->reference_no}.");
    }

    /**
     * Display a borrow request status lookup form and matching request details.
     */
    public function status(Request $request, ?string $reference_no = null): View
    {
        if ($reference_no !== null && trim($reference_no) !== '') {
            $referenceNo = trim($reference_no);
        } elseif ($request->has('reference_no')) {
            $referenceNo = trim((string) $request->query('reference_no', ''));
        } else {
            $referenceNo = trim((string) session('last_reference_no', ''));
        }

        $searched = $referenceNo !== '';
        $borrowRequest = null;

        if ($searched) {
            $borrowRequest = BorrowRequest::with('items.equipment.category')
                ->where('reference_no', $referenceNo)
                ->first();
        }

        return view('borrow.status', compact('borrowRequest', 'referenceNo', 'searched'));
    }

    /**
     * Generate a unique borrow request reference number in CCS-YYYYMMDD-XXXX format.
     */
    private function generateUniqueReferenceNo(): string
    {
        $datePrefix = 'CCS-' . now()->format('Ymd') . '-';

        do {
            $referenceNo = $datePrefix . strtoupper(Str::random(4));
        } while (BorrowRequest::where('reference_no', $referenceNo)->exists());

        return $referenceNo;
    }
}
