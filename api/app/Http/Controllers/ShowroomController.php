<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ShowroomController extends Controller
{
    /**
     * Get public showroom data by slug (only for public visibility)
     */
    public function show($slug)
    {
        $user = User::where('showroom_slug', $slug)
            ->where('showroom_enabled', true)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Showroom not found'], 404);
        }

        // Only allow access if showroom is public
        if (!$user->showroomIsPublic()) {
            return response()->json([
                'error' => 'This showroom is private. Use the private link.',
                'is_private' => true
            ], 403);
        }

        return $this->getShowroomData($user);
    }

    /**
     * Get showroom data by private token (for private/password showrooms)
     */
    public function showPrivate($token)
    {
        $user = User::where('showroom_private_token', $token)
            ->where('showroom_enabled', true)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Showroom not found'], 404);
        }

        // If password protected, check if password verification required
        if ($user->showroomRequiresPassword()) {
            return response()->json([
                'requires_password' => true,
                'company' => [
                    'name' => $user->company_name ?? $user->name,
                    'logo' => $user->company_logo_url,
                    'theme_color' => $user->theme_color ?? '#6366f1',
                ]
            ]);
        }

        return $this->getShowroomData($user);
    }

    /**
     * Verify password for password-protected showroom
     */
    public function verifyPassword(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        $user = User::where('showroom_private_token', $token)
            ->where('showroom_enabled', true)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Showroom not found'], 404);
        }

        if (!$user->verifyShowroomPassword($request->password)) {
            return response()->json(['error' => 'Invalid password'], 401);
        }

        // Return full showroom data after successful verification
        return $this->getShowroomData($user, true);
    }

    /**
     * Helper: Get showroom data for a user
     */
    private function getShowroomData(User $user, bool $verified = false)
    {
        // Get only public/featured models with collection and images
        // Order: featured first, then public (using CASE for better SQL compatibility)
        $models = $user->models3d()
            ->with(['collection:id,name,color', 'images'])
            ->whereIn('visibility', ['public', 'featured'])
            ->orderByRaw("CASE WHEN visibility = 'featured' THEN 0 ELSE 1 END")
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
                'logo' => $user->company_logo_url,
                'description' => $user->company_description,
                'theme_color' => $user->theme_color ?? '#6366f1',
                'plan' => $user->plan ?? 'free',
                'banner' => $user->showroom_banner_url,
                'showroom_theme' => $user->showroom_theme ?? 'grid',
                'showroom_intro_enabled' => $user->showroom_intro_enabled ?? false,
                'showroom_studio_enabled' => $user->showroom_studio_enabled ?? true,
                'showroom_contact_enabled' => $user->showroom_contact_enabled ?? true,
            ],
            'models' => $models,
            'collections' => $collections,
            'verified' => $verified
        ]);
    }
}
