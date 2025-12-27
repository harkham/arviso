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

        // 🚫 Exclude owner from analytics - don't track if authenticated user is the model owner
        try {
            $authUser = auth('api')->user();
            if ($authUser && $authUser->id === $model->user_id) {
                return response()->json(['success' => true, 'views' => $model->view_count, 'owner_excluded' => true]);
            }
        } catch (\Exception $e) {
            // No auth token or invalid - continue tracking as visitor
        }

        // Basic Device Detection
        $ua = $request->userAgent();
        $deviceType = 'desktop';
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $ua)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', $ua)) {
            $deviceType = 'mobile';
        }

        // Geo Detection (Cloudflare or Basic)
        $country = $request->header('CF-IPCountry'); // Cloudflare
        $city = $request->header('CF-IPCity'); // Cloudflare (Enterprise usually)

        // Localhost / Dev Environment Fallback
        if (!$country) {
            $ip = $request->ip();
            if ($ip === '127.0.0.1' || $ip === '::1') {
                $country = 'FR'; // Default to France for local testing
                $city = 'Paris';
            }
        }
        
        // Referrer Domain
        $referrer = $request->header('Referer');
        $referrerDomain = $referrer ? parse_url($referrer, PHP_URL_HOST) : null;

        // Create detailed view record
        ModelView::create([
            'model_id' => $modelId,
            'ip_hash' => hash('sha256', $request->ip()),
            'user_agent' => substr($ua, 0, 255),
            'referrer' => $referrer,
            'referrer_domain' => $referrerDomain,
            'device_type' => $deviceType,
            'country_code' => $country,
            'city' => $city,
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
     * Track an event (AR Activation, etc.)
     */
    public function trackEvent(Request $request)
    {
        $request->validate([
            'event_type' => 'required|string',
            'model_id' => 'nullable|exists:models_3d,id',
            'owner_id' => 'nullable|exists:users,id', // NEW: Support explicit owner ID
            'metadata' => 'nullable|array'
        ]);

        $modelId = $request->input('model_id');
        $ownerId = $request->input('owner_id');
        $userId = $ownerId; // Default to explicit owner if provided
        $model = null;

        if ($modelId) {
            $model = Model3D::find($modelId);
            $userId = $model->user_id; // Override with model owner if model exists
        }

        // 🚫 Exclude owner from analytics
        try {
            $authUser = auth('api')->user();
            if ($authUser && $userId && $authUser->id === $userId) {
                return response()->json(['success' => true, 'owner_excluded' => true]);
            }
        } catch (\Exception $e) {
            // No auth token or invalid - continue tracking as visitor
        }

        if (!$userId) {
             // Should verify if this case is valid - for now maybe return error or allow generic events?
             // Assuming showroom_visit MUST have an owner_id passed.
             if ($request->input('event_type') === 'showroom_visit' && !$ownerId) {
                 return response()->json(['error' => 'Owner ID required for showroom visit'], 400);
             }
        }

        \App\Models\AnalyticsEvent::create([
            'user_id' => $userId,
            'model_id' => $modelId,
            'event_type' => $request->input('event_type'),
            'metadata' => $request->input('metadata'),
            'ip_hash' => hash('sha256', $request->ip()),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Get analytics for authenticated user's models
     */
    public function getStats(Request $request)
    {
        $user = auth()->user();
        $days = $request->query('days', 7);
        $days = in_array($days, [7, 30]) ? $days : 7;
        
        $startDate = Carbon::today()->subDays($days - 1);

        // 1. Basic Stats
        $models = $user->models3d()
            ->select('id', 'name', 'view_count')
            ->orderByDesc('view_count')
            ->get();

        $totalViews = $models->sum('view_count');
        $topModels = $models->take(5);

        // 2. Chart Data (History)
        $dailyData = AnalyticsDaily::where('user_id', $user->id)
            ->where('date', '>=', $startDate)
            ->selectRaw('date, SUM(views) as views')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('views', 'date')
            ->toArray();

        $chartData = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->toDateString();
            $chartData[] = [
                'date' => $date,
                'label' => Carbon::parse($date)->format('d/m'),
                'views' => $dailyData[$date] ?? 0
            ];
        }

        // 3. New Aggregations (From ModelView table)
        // Note: For high traffic, this should be pre-aggregated, but for now live query is okay.
        
        // Device Breakdown
        $deviceStats = ModelView::whereIn('model_id', $models->pluck('id'))
            ->where('created_at', '>=', $startDate)
            ->selectRaw('device_type, count(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();

        // Geo Breakdown (Top 5 Countries)
        $geoStats = ModelView::whereIn('model_id', $models->pluck('id'))
            ->where('created_at', '>=', $startDate)
            ->whereNotNull('country_code')
            ->selectRaw('country_code, count(*) as count')
            ->groupBy('country_code')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Top Sources
        $sourceStats = ModelView::whereIn('model_id', $models->pluck('id'))
            ->where('created_at', '>=', $startDate)
            ->whereNotNull('referrer_domain')
            ->selectRaw('referrer_domain, count(*) as count')
            ->groupBy('referrer_domain')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // AR Activations
        $arActivations = \App\Models\AnalyticsEvent::where('user_id', $user->id)
            ->where('event_type', 'ar_activation')
            ->where('created_at', '>=', $startDate)
            ->count();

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
            // Stats 2.0
            'devices' => $deviceStats,
            'countries' => $geoStats,
            'sources' => $sourceStats,
            'ar_activations' => $arActivations
        ]);
    }
}

