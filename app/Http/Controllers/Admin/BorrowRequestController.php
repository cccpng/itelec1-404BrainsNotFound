<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BorrowRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = BorrowRequest::withCount('items')
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.requests.index', [
            'requests' => $requests,
            'statuses' => BorrowRequest::STATUSES,
        ]);
    }

    public function show(BorrowRequest $borrowRequest): View
    {
        $borrowRequest->load('items.equipment.category');

        return view('admin.requests.show', [
            'borrowRequest' => $borrowRequest,
            'statuses'      => BorrowRequest::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, BorrowRequest $borrowRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(BorrowRequest::STATUSES)],
        ]);

        $borrowRequest->update(['status' => $validated['status']]);

        return back()->with('success', "Request {$borrowRequest->reference_no} marked as {$borrowRequest->status}.");
    }
}
