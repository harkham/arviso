<?php

namespace App\Http\Controllers;

use App\Models\ModelImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModelImageController extends Controller
{
    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }
    public function store(Request $request, $modelId, ImageService $imageService)
    {
        $model = auth()->user()->models3d()->findOrFail($modelId);
        
        $request->validate([
             'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        
        // Compress and store the image
        $path = $imageService->compressAndStore(
            $file,
            "models/{$model->id}/images",
            'model_image'
        );

        $image = $model->images()->create([
            'file_path' => $path,
            'is_thumbnail' => $model->images()->count() === 0
        ]);

        return response()->json($image, 201);
    }

    public function destroy($id)
    {
        $image = ModelImage::whereHas('model3d', function($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        if (Storage::disk($this->storageDisk())->exists($image->file_path)) {
            Storage::disk($this->storageDisk())->delete($image->file_path);
        }
        
        $wasThumbnail = $image->is_thumbnail;
        $modelId = $image->model_3d_id;
        
        $image->delete();
        
        if ($wasThumbnail) {
             $firstImage = ModelImage::where('model_3d_id', $modelId)->first();
             if ($firstImage) {
                 $firstImage->update(['is_thumbnail' => true]);
             }
        }

        return response()->json(['message' => 'Image deleted']);
    }

    public function setThumbnail($id)
    {
        $image = ModelImage::whereHas('model3d', function($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        ModelImage::where('model_3d_id', $image->model_3d_id)
            ->update(['is_thumbnail' => false]);
            
        $image->update(['is_thumbnail' => true]);

        return response()->json($image);
    }
}
