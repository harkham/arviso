<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Model3D;

class WidgetController extends Controller
{
    /**
     * Get model data for external widget embed
     * Public endpoint - no auth required
     */
    public function show($id)
    {
        $model = Model3D::with('user:id,company_name,company_logo,theme_color')
            ->where('id', $id)
            ->where('embed_enabled', true)
            ->whereIn('visibility', ['public', 'featured'])
            ->first();

        if (!$model) {
            return response()->json([
                'error' => 'Model not found or embedding not allowed'
            ], 404);
        }

        // Track widget view
        $model->increment('view_count');

        return response()->json([
            'id' => $model->id,
            'name' => $model->name,
            'description' => $model->description,
            'file_path' => $model->file_path,
            'usdz_path' => $model->usdz_path,
            'ar_scale_locked' => $model->ar_scale_locked,
            'price' => $model->price,
            'currency' => $model->currency,
            'company' => [
                'name' => $model->user->company_name,
                'logo' => $model->user->company_logo,
                'theme_color' => $model->user->theme_color ?? '#6366f1',
            ]
        ]);
    }
}
