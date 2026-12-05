<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $equipment = Equipment::with('category')
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->category))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $categories = EquipmentCategory::orderBy('name')->get();

        return view('catalog', compact('equipment', 'categories'));
    }
}