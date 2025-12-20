<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Model3DController extends Controller
{
    public function index()
    {
        return response()->json(auth()->user()->models3d);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:glb,gltf,zip', // AR formats
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('models', 'public');

            $model = auth()->user()->models3d()->create([
                'name' => $request->name,
                'description' => $request->description,
                'file_path' => $path,
            ]);

            return response()->json($model, 201);
        }

        return response()->json(['error' => 'File not found'], 400);
    }
}
