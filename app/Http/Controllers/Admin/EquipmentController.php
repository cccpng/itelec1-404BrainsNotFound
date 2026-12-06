<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * List all catalog equipment (with optional search).
     */
    public function index(Request $request): View
    {
        $equipment = Equipment::with('category')
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->q . '%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.equipment.index', compact('equipment'));
    }

    public function create(): View
    {
        return view('admin.equipment.create', [
            'equipment'  => new Equipment(),
            'categories' => EquipmentCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Equipment::create($this->validated($request));

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment created successfully.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.edit', [
            'equipment'  => $equipment,
            'categories' => EquipmentCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($this->validated($request));

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        // borrow_request_items.equipment_id is restrictOnDelete, so block gracefully.
        if ($equipment->borrowRequestItems()->exists()) {
            return redirect()->route('admin.equipment.index')
                ->with('error', "Cannot delete \"{$equipment->name}\" because it is part of existing borrow requests.");
        }

        $equipment->delete();

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id'      => ['required', 'integer', 'exists:equipment_categories,id'],
            'name'             => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:2000'],
            'quantity_on_hand' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'category_id.required' => 'Please choose a category.',
            'category_id.exists'   => 'The selected category does not exist.',
        ]);
    }
}
