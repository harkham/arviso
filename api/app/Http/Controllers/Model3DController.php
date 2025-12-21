<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Model3DController extends Controller
{
    public function index()
    {
        return response()->json(auth()->user()->models3d);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check plan limit
        if (!$user->canUploadModel()) {
            $limits = $user->getPlanLimits();
            return response()->json([
                'error' => 'Limite atteinte',
                'message' => "Votre plan {$limits['name']} est limité à {$limits['models']} modèles. Passez au plan supérieur pour en ajouter plus.",
                'upgrade' => true
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:glb,gltf,zip', // AR formats
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('models', 'public');

            $model = $user->models3d()->create([
                'name' => $request->name,
                'description' => $request->description,
                'file_path' => $path,
            ]);

            return response()->json($model, 201);
        }

        return response()->json(['error' => 'File not found'], 400);
    }

    public function destroy($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Delete file from storage
        if ($model->file_path && Storage::disk('public')->exists($model->file_path)) {
            Storage::disk('public')->delete($model->file_path);
        }

        $model->delete();

        return response()->json(['message' => 'Model deleted'], 200);
    }

    public function updateVisibility(Request $request, $id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $validated = $request->validate([
            'visibility' => 'required|in:private,public,featured',
        ]);

        $model->update($validated);

        return response()->json([
            'message' => 'Visibility updated',
            'model' => $model
        ]);
    }

    public function update(Request $request, $id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500',
            'long_description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'specifications' => 'nullable|array',
            'category' => 'nullable|string|max:100',
            'collection_id' => 'nullable|integer|exists:collections,id',
            'status' => 'nullable|in:available,out_of_stock,coming_soon,discontinued',
        ]);

        $model->update($validated);

        return response()->json([
            'message' => 'Model updated',
            'model' => $model
        ]);
    }
}
