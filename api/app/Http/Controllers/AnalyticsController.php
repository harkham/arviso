<?php

namespace App\Http\Controllers;

use App\Models\Model3D;
use App\Models\ModelView;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    /**
     * Track a model view (public endpoint)
     */
    public function trackView(Request $request, $modelId)
    {
        $model = Model3D::find($modelId);

        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        // Check if model is public
        if (!in_array($model->visibility, ['public', 'featured'])) {
            return response()->json(['error' => 'Model not public'], 403);
        }

        // Create detailed view record
        ModelView::create([
            'model_id' => $modelId,
            'ip_hash' => hash('sha256', $request->ip()),
            'user_agent' => substr($request->userAgent(), 0, 255),
            'referrer' => $request->header('Referer'),
        ]);

        // Increment view count
        $model->increment('view_count');

        return response()->json(['success' => true, 'views' => $model->view_count]);
    }

    /**
     * Get analytics for authenticated user's models
     */
    public function getStats()
    {
        $user = auth()->user();
        
        $models = $user->models3d()
            ->select('id', 'name', 'view_count')
            ->orderByDesc('view_count')
            ->get();

        $totalViews = $models->sum('view_count');
        $topModels = $models->take(5);

        // Get views over last 7 days
        $recentViews = ModelView::whereIn('model_id', $user->models3d()->pluck('id'))
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'total_views' => $totalViews,
            'top_models' => $topModels,
            'recent_views' => $recentViews,
        ]);
    }
}
