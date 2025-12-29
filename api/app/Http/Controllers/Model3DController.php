<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ConvertModelFormat;

class Model3DController extends Controller
{
    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }
    public function index()
    {
        return response()->json(auth()->user()->models3d()->with('images')->get());
    }

    /**
     * Get all models with active conversions for the current user
     */
    public function getConversionsStatus()
    {
        $models = auth()->user()->models3d()
            ->whereIn('conversion_status', ['pending', 'processing'])
            ->select('id', 'name', 'conversion_status', 'updated_at')
            ->get();

        return response()->json([
            'converting' => $models,
            'count' => $models->count(),
        ]);
    }

    public function show($id)
    {
        $model = auth()->user()->models3d()->with('images')->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        return response()->json($model);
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

        // Check file size limit
        $limits = $user->getPlanLimits();
        $maxSizeMB = $limits['max_file_size_mb'] ?? 5;
        $maxSizeBytes = $maxSizeMB * 1024 * 1024;

        if ($request->hasFile('file') && $request->file('file')->getSize() > $maxSizeBytes) {
            $fileSizeMB = round($request->file('file')->getSize() / 1024 / 1024, 1);
            return response()->json([
                'error' => 'Fichier trop volumineux',
                'message' => "Le fichier GLB ({$fileSizeMB} MB) dépasse la limite de {$maxSizeMB} MB pour votre plan.",
                'upgrade' => true
            ], 413);
        }

        if ($request->hasFile('file_usdz') && $request->file('file_usdz')->getSize() > $maxSizeBytes) {
            $fileSizeMB = round($request->file('file_usdz')->getSize() / 1024 / 1024, 1);
            return response()->json([
                'error' => 'Fichier trop volumineux',
                'message' => "Le fichier USDZ ({$fileSizeMB} MB) dépasse la limite de {$maxSizeMB} MB pour votre plan.",
                'upgrade' => true
            ], 413);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:glb,gltf,zip|max:' . ($maxSizeMB * 1024),
            'file_usdz' => 'nullable|file|mimes:usdz,zip|max:' . ($maxSizeMB * 1024),
        ]);

        // At least one file required
        if (!$request->hasFile('file') && !$request->hasFile('file_usdz')) {
            return response()->json(['error' => 'Au moins un fichier (GLB ou USDZ) est requis'], 400);
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // Handle GLB file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Additional security: verify MIME type
            $allowedMimes = ['model/gltf-binary', 'model/gltf+json', 'application/zip', 'application/octet-stream'];
            $mimeType = $file->getMimeType();
            if (!in_array($mimeType, $allowedMimes) && !in_array($file->getClientOriginalExtension(), ['glb', 'gltf', 'zip'])) {
                return response()->json(['error' => 'Type de fichier non autorisé'], 422);
            }
            $data['file_path'] = $file->store('models', $this->storageDisk());
        }

        // Handle USDZ file
        if ($request->hasFile('file_usdz')) {
            $file = $request->file('file_usdz');
            // Additional security: verify MIME type
            $allowedMimes = ['model/vnd.usdz+zip', 'application/zip', 'application/octet-stream'];
            $mimeType = $file->getMimeType();
            if (!in_array($mimeType, $allowedMimes) && !in_array($file->getClientOriginalExtension(), ['usdz', 'zip'])) {
                return response()->json(['error' => 'Type de fichier non autorisé'], 422);
            }
            $data['usdz_path'] = $file->store('models', $this->storageDisk());
        }

        $model = $user->models3d()->create($data);

        // Auto-convert if only one format provided
        $autoConvert = $request->input('auto_convert', true);
        if ($autoConvert) {
            if ($model->file_path && !$model->usdz_path) {
                $model->update(['conversion_status' => 'pending']);
                ConvertModelFormat::dispatch($model->id, 'usdz');
            } elseif ($model->usdz_path && !$model->file_path) {
                $model->update(['conversion_status' => 'pending']);
                ConvertModelFormat::dispatch($model->id, 'glb');
            }
        }

        return response()->json($model, 201);
    }

    public function destroy($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Delete GLB file from storage
        if ($model->file_path && Storage::disk($this->storageDisk())->exists($model->file_path)) {
            Storage::disk($this->storageDisk())->delete($model->file_path);
        }

        // Delete USDZ file from storage
        if ($model->usdz_path && Storage::disk($this->storageDisk())->exists($model->usdz_path)) {
            Storage::disk($this->storageDisk())->delete($model->usdz_path);
        }

        $model->delete();

        return response()->json(['message' => 'Model deleted'], 200);
    }

    public function updateVisibility(Request $request, $id)
    {
        $user = auth()->user();
        $model = $user->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $validated = $request->validate([
            'visibility' => 'required|in:private,public,featured',
        ]);

        $newVisibility = $validated['visibility'];
        
        // Check limit when trying to make public or featured (only if currently private)
        if (in_array($newVisibility, ['public', 'featured']) && $model->visibility === 'private') {
            if (!$user->canMakeModelPublic()) {
                $limits = $user->getPlanLimits();
                return response()->json([
                    'error' => 'Limite atteinte',
                    'message' => "Votre plan est limité à {$limits['models']} modèles publics. Passez un autre modèle en privé ou passez à un forfait supérieur.",
                    'upgrade' => true
                ], 403);
            }
        }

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
            'currency' => 'nullable|string|max:3',
            'specifications' => 'nullable|array',
            'collection_id' => 'nullable|integer|exists:collections,id',
            'ar_scale_locked' => 'nullable|boolean',
            'embed_enabled' => 'nullable|boolean',
        ]);

        // Handle price - allow clearing (set to null)
        $price = $request->input('price');
        if ($price === '' || $price === null) {
            $model->price = null;
        } elseif (is_numeric($price)) {
            $model->price = (float) $price;
        }

        // Handle status - allow clearing (set to null)
        $status = $request->input('status');
        if ($status === '' || $status === null) {
            $model->status = null;
        } elseif (in_array($status, ['available', 'out_of_stock', 'coming_soon', 'discontinued'])) {
            $model->status = $status;
        }

        $model->fill($validated);
        $model->save();

        return response()->json([
            'message' => 'Model updated',
            'model' => $model
        ]);
    }



    /**
     * Convert a model to another format (GLB <-> USDZ)
     */
    public function convert(Request $request, $id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $validated = $request->validate([
            'target_format' => 'required|in:glb,usdz',
        ]);

        $targetFormat = $validated['target_format'];

        // Check if source exists
        if ($targetFormat === 'usdz' && !$model->file_path) {
            return response()->json(['error' => 'No GLB file to convert'], 400);
        }
        if ($targetFormat === 'glb' && !$model->usdz_path) {
            return response()->json(['error' => 'No USDZ file to convert'], 400);
        }

        // Check if target already exists
        if ($targetFormat === 'usdz' && $model->usdz_path) {
            return response()->json(['error' => 'USDZ already exists'], 400);
        }
        if ($targetFormat === 'glb' && $model->file_path) {
            return response()->json(['error' => 'GLB already exists'], 400);
        }

        // Dispatch conversion job
        $model->update(['conversion_status' => 'pending']);
        ConvertModelFormat::dispatch($model->id, $targetFormat);

        return response()->json([
            'message' => 'Conversion started',
            'model' => $model->fresh(),
        ]);
    }

    /**
     * Cancel an ongoing conversion
     */
    public function cancelConversion($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Only cancel if conversion is in progress
        if (!in_array($model->conversion_status, ['pending', 'processing'])) {
            return response()->json(['error' => 'No conversion in progress'], 400);
        }

        $model->conversion_status = 'cancelled';
        $model->save();

        return response()->json($model->fresh()->load('images'));
    }

    /**
     * Get queue position for a model's conversion
     */
    public function getQueuePosition($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // If not pending, no queue position
        if (!in_array($model->conversion_status, ['pending', 'processing'])) {
            return response()->json([
                'in_queue' => false,
                'position' => 0,
                'total_pending' => 0,
            ]);
        }

        // Count models with pending/processing status that were updated before this one
        // (they are ahead in the queue)
        $ahead = \App\Models\Model3D::whereIn('conversion_status', ['pending', 'processing'])
            ->where('updated_at', '<', $model->updated_at)
            ->count();

        // Total pending conversions
        $totalPending = \App\Models\Model3D::whereIn('conversion_status', ['pending', 'processing'])
            ->count();

        return response()->json([
            'in_queue' => true,
            'position' => $ahead + 1, // 1-indexed position
            'total_pending' => $totalPending,
            'is_processing' => $model->conversion_status === 'processing',
        ]);
    }

    /**
     * Update model files (GLB or USDZ)
     */
    public function updateFile(Request $request, $id)
    {
        $user = auth()->user();
        $model = $user->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Check file size limit
        $limits = $user->getPlanLimits();
        $maxSizeMB = $limits['max_file_size_mb'] ?? 5;
        $maxSizeBytes = $maxSizeMB * 1024 * 1024;

        // Handle GLB file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            if ($file->getSize() > $maxSizeBytes) {
                $fileSizeMB = round($file->getSize() / 1024 / 1024, 1);
                return response()->json([
                    'error' => 'Fichier trop volumineux',
                    'message' => "Le fichier GLB ({$fileSizeMB} MB) dépasse la limite de {$maxSizeMB} MB pour votre plan.",
                    'upgrade' => true
                ], 413);
            }

            // Additional security: verify MIME type
            $allowedMimes = ['model/gltf-binary', 'model/gltf+json', 'application/zip', 'application/octet-stream'];
            $mimeType = $file->getMimeType();
            if (!in_array($mimeType, $allowedMimes) && !in_array($file->getClientOriginalExtension(), ['glb', 'gltf', 'zip'])) {
                return response()->json(['error' => 'Type de fichier non autorisé'], 422);
            }

            // Delete old file if exists
            if ($model->file_path && Storage::disk($this->storageDisk())->exists($model->file_path)) {
                Storage::disk($this->storageDisk())->delete($model->file_path);
            }

            // Store new file
            $model->file_path = $file->store('models', $this->storageDisk());
            $model->conversion_status = ''; // Reset conversion status
        }

        // Handle USDZ file
        if ($request->hasFile('file_usdz')) {
            $file = $request->file('file_usdz');
            
            if ($file->getSize() > $maxSizeBytes) {
                $fileSizeMB = round($file->getSize() / 1024 / 1024, 1);
                return response()->json([
                    'error' => 'Fichier trop volumineux',
                    'message' => "Le fichier USDZ ({$fileSizeMB} MB) dépasse la limite de {$maxSizeMB} MB pour votre plan.",
                    'upgrade' => true
                ], 413);
            }

            // Additional security: verify MIME type
            $allowedMimes = ['model/vnd.usdz+zip', 'application/zip', 'application/octet-stream'];
            $mimeType = $file->getMimeType();
            if (!in_array($mimeType, $allowedMimes) && !in_array($file->getClientOriginalExtension(), ['usdz', 'zip'])) {
                return response()->json(['error' => 'Type de fichier non autorisé'], 422);
            }

            // Delete old file if exists
            if ($model->usdz_path && Storage::disk($this->storageDisk())->exists($model->usdz_path)) {
                Storage::disk($this->storageDisk())->delete($model->usdz_path);
            }

            // Store new file
            $model->usdz_path = $file->store('models', $this->storageDisk());
            $model->conversion_status = ''; // Reset conversion status
        }

        $model->save();

        return response()->json($model->fresh()->load('images'));
    }

    /**
     * Delete GLB file
     */
    public function deleteGlbFile($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Cannot delete if it's the only file
        if (!$model->usdz_path) {
            return response()->json([
                'error' => 'Impossible de supprimer',
                'message' => 'Vous ne pouvez pas supprimer le seul fichier du modèle. Ajoutez d\'abord un fichier USDZ.'
            ], 400);
        }

        // Delete file from storage
        if ($model->file_path && Storage::disk($this->storageDisk())->exists($model->file_path)) {
            Storage::disk($this->storageDisk())->delete($model->file_path);
        }

        $model->file_path = null;
        $model->conversion_status = '';
        $model->save();

        return response()->json($model->fresh()->load('images'));
    }

    /**
     * Delete USDZ file
     */
    public function deleteUsdzFile($id)
    {
        $model = auth()->user()->models3d()->find($id);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Cannot delete if it's the only file
        if (!$model->file_path) {
            return response()->json([
                'error' => 'Impossible de supprimer',
                'message' => 'Vous ne pouvez pas supprimer le seul fichier du modèle. Ajoutez d\'abord un fichier GLB.'
            ], 400);
        }

        // Delete file from storage
        if ($model->usdz_path && Storage::disk($this->storageDisk())->exists($model->usdz_path)) {
            Storage::disk($this->storageDisk())->delete($model->usdz_path);
        }

        $model->usdz_path = null;
        $model->conversion_status = '';
        $model->save();

        return response()->json($model->fresh()->load('images'));
    }
}
