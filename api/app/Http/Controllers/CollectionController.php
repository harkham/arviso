<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    /**
     * List all collections for authenticated user
     */
    public function index()
    {
        $collections = auth()->user()->collections()
            ->withCount('models')
            ->orderBy('sort_order')
            ->get();

        return response()->json($collections);
    }

    /**
     * Create a new collection
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check plan limit
        if (!$user->canCreateCollection()) {
            $limits = $user->getPlanLimits();
            return response()->json([
                'error' => 'Limite atteinte',
                'message' => "Votre plan {$limits['name']} est limité à {$limits['collections']} collection(s). Passez au plan supérieur pour en créer plus.",
                'upgrade' => true
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $collection = $user->collections()->create($validated);

        return response()->json($collection, 201);
    }

    /**
     * Update a collection
     */
    public function update(Request $request, $id)
    {
        $collection = auth()->user()->collections()->find($id);

        if (!$collection) {
            return response()->json(['error' => 'Collection not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'sort_order' => 'nullable|integer',
        ]);

        $collection->update($validated);

        return response()->json($collection);
    }

    /**
     * Delete a collection
     */
    public function destroy($id)
    {
        $collection = auth()->user()->collections()->find($id);

        if (!$collection) {
            return response()->json(['error' => 'Collection not found'], 404);
        }

        // Set models in this collection to null
        $collection->models()->update(['collection_id' => null]);
        
        $collection->delete();

        return response()->json(['message' => 'Collection deleted']);
    }
}
