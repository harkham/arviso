<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ShowroomController extends Controller
{
    /**
     * Get public showroom data by slug (no auth required)
     */
    public function show($slug)
    {
        $user = User::where('showroom_slug', $slug)
            ->where('showroom_enabled', true)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Showroom not found'], 404);
        }

        // Get only public/featured models with collection
        $models = $user->models3d()
            ->with('collection:id,name,color')
            ->whereIn('visibility', ['public', 'featured'])
            ->orderByRaw("FIELD(visibility, 'featured', 'public')")
            ->get();

        // Get collections that have public models
        $collectionIds = $models->pluck('collection_id')->filter()->unique();
        $collections = $user->collections()
            ->whereIn('id', $collectionIds)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'color']);

        return response()->json([
            'company' => [
                'name' => $user->company_name ?? $user->name,
                'logo' => $user->company_logo,
                'description' => $user->company_description,
                'theme_color' => $user->theme_color ?? '#6366f1',
                'plan' => $user->plan ?? 'free',
                'banner' => $user->showroom_banner,
            ],
            'models' => $models,
            'collections' => $collections
        ]);
    }
}

