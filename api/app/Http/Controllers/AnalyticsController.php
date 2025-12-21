<?php

namespace App\Http\Controllers;

use App\Models\Model3D;
use App\Models\ModelView;
use App\Models\AnalyticsDaily;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

        // Update daily analytics
        $today = Carbon::today()->toDateString();
        AnalyticsDaily::updateOrCreate(
            ['user_id' => $model->user_id, 'model3d_id' => $modelId, 'date' => $today],
            []
        )->increment('views');

        return response()->json(['success' => true, 'views' => $model->view_count]);
    }

    /**
     * Get analytics for authenticated user's models
     */
    public function getStats(Request $request)
    {
        $user = auth()->user();
        $days = $request->query('days', 7);
        $days = in_array($days, [7, 30]) ? $days : 7;
        
        $models = $user->models3d()
            ->select('id', 'name', 'view_count')
            ->orderByDesc('view_count')
            ->get();

        $totalViews = $models->sum('view_count');
        $topModels = $models->take(5);

        // Get daily views for chart
        $startDate = Carbon::today()->subDays($days - 1);
        
        $dailyData = AnalyticsDaily::where('user_id', $user->id)
            ->where('date', '>=', $startDate)
            ->selectRaw('date, SUM(views) as views')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('views', 'date')
            ->toArray();

        // Fill in missing dates with 0
        $chartData = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->toDateString();
            $chartData[] = [
                'date' => $date,
                'label' => Carbon::parse($date)->format('d/m'),
                'views' => $dailyData[$date] ?? 0
            ];
        }

        // Per-model breakdown for Pro+
        $limits = $user->getPlanLimits();
        $modelBreakdown = null;
        if ($limits['analytics'] === 'full') {
            $modelBreakdown = AnalyticsDaily::where('user_id', $user->id)
                ->where('date', '>=', $startDate)
                ->whereNotNull('model3d_id')
                ->selectRaw('model3d_id, SUM(views) as views')
                ->groupBy('model3d_id')
                ->with('model3d:id,name')
                ->orderByDesc('views')
                ->limit(10)
                ->get();
        }

        return response()->json([
            'total_views' => $totalViews,
            'top_models' => $topModels,
            'chart_data' => $chartData,
            'model_breakdown' => $modelBreakdown,
            'period' => $days,
        ]);
    }
}

