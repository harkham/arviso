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
    public function show(Request $request, $id)
    {
        $model = Model3D::with('user:id,company_name,company_logo,theme_color,allowed_embed_domains')
            ->where('id', $id)
            ->where('embed_enabled', true)
            ->whereIn('visibility', ['public', 'featured'])
            ->first();

        if (!$model) {
            return response()->json([
                'error' => 'Model not found or embedding not allowed'
            ], 404);
        }

        // Security: Check allowed domains if configured
        $allowedDomains = $model->user->allowed_embed_domains;
        if (!empty($allowedDomains) && is_array($allowedDomains)) {
            $origin = $request->header('Origin') ?? $request->header('Referer');
            
            if (!$origin) {
                // If no origin/referer provided and restriction is active, block it
                return response()->json(['error' => 'Origin header required for this model'], 403);
            }

            $isAllowed = false;
            foreach ($allowedDomains as $domain) {
                // Remove protocol and trailing slashes for comparison to be safe, 
                // or assume exact match. Let's do a loose containment check for flexibility.
                // Best practice: Check if origin starts with the allowed domain (if full url) 
                // or if origin contains the domain (if just domain name).
                if (str_contains($origin, $domain)) {
                    $isAllowed = true;
                    break;
                }
            }

            if (!$isAllowed) {
                return response()->json([
                    'error' => 'Domain not authorized to embed this model'
                ], 403);
            }
        }

        // Track widget view
        $model->increment('view_count');

        // Generate Signed URLs (Valid for 15 minutes)
        // This prevents the URL from being shared or used on other sites permanently
        // Note: For this to be fully effective, the R2 bucket should be set to Private.
        $storage = \Illuminate\Support\Facades\Storage::disk($model->storageDisk());
        $signedGlb = $model->file_path ? $storage->temporaryUrl($model->file_path, now()->addMinutes(15)) : null;
        $signedUsdz = $model->usdz_path ? $storage->temporaryUrl($model->usdz_path, now()->addMinutes(15)) : null;

        return response()->json([
            'id' => $model->id,
            'name' => $model->name,
            'description' => $model->description,
            'file_url' => $signedGlb, 
            'usdz_url' => $signedUsdz,
            'ar_scale_locked' => $model->ar_scale_locked,
            'price' => $model->price,
            'currency' => $model->currency,
            'company' => [
                'name' => $model->user->company_name,
                'logo' => $model->user->company_logo_url,
                'theme_color' => $model->user->theme_color ?? '#6366f1',
            ]
        ]);
    }
}
