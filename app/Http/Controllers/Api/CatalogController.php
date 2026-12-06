<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * GET /api/catalog — equipment from the database as JSON.
     * Optional filters: ?q=search&category=ID
     */
    public function index(Request $request): JsonResponse
    {
        $items = Equipment::with('category')
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->category))
            ->orderBy('name')
            ->get()
            ->map(fn (Equipment $e) => [
                'id'               => $e->id,
                'name'             => $e->name,
                'description'      => $e->description,
                'quantity_on_hand' => $e->quantity_on_hand,
                'category'         => [
                    'id'   => $e->category->id,
                    'name' => $e->category->name,
                ],
            ]);

        return response()->json([
            'count' => $items->count(),
            'data'  => $items->values(),
        ]);
    }
}
