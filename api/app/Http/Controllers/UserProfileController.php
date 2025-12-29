<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserProfileController extends Controller
{
    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }
    public function update(Request $request, ImageService $imageService)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'allowed_embed_domains' => 'nullable|array',
            'allowed_embed_domains.*' => 'string|max:255',
        ]);

        // Handle logo file upload with compression
        if ($request->hasFile('company_logo')) {
            // Delete old logo if exists
            if ($user->company_logo && Storage::disk($this->storageDisk())->exists($user->company_logo)) {
                Storage::disk($this->storageDisk())->delete($user->company_logo);
            }
            
            $path = $imageService->compressAndStore(
                $request->file('company_logo'),
                'logos',
                'logo'
            );
            $validated['company_logo'] = $path;
        } else {
            // Don't update logo if no file provided
            unset($validated['company_logo']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    public function checkSlug(Request $request)
    {
        $request->validate([
            'slug' => 'required|string|max:50|regex:/^[a-z0-9-]+$/',
        ]);

        $exists = \App\Models\User::where('showroom_slug', $request->slug)
            ->where('id', '!=', auth()->id())
            ->exists();

        return response()->json(['available' => !$exists]);
    }

    public function updateShowroom(Request $request, ImageService $imageService)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'showroom_enabled' => 'required',
            'showroom_slug' => 'nullable|string|max:50|regex:/^[a-z0-9-]+$/|unique:users,showroom_slug,' . $user->id,
            'theme_color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'showroom_intro_enabled' => 'nullable',
            'showroom_studio_enabled' => 'nullable',
            'showroom_contact_enabled' => 'nullable',
            'showroom_contact_email' => 'nullable|email|max:255',
            'showroom_banner' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'showroom_visibility' => 'nullable|in:public,private,password',
            'showroom_password' => 'nullable|string|min:4',
            'showroom_theme' => 'nullable|in:grid,hero,list,carousel,immersive,technical,storytelling,instagram,cinematic',
        ]);

        // Convert string "1"/"0" to boolean
        $validated['showroom_enabled'] = filter_var($validated['showroom_enabled'], FILTER_VALIDATE_BOOLEAN);
        if (isset($validated['showroom_intro_enabled'])) {
            $validated['showroom_intro_enabled'] = filter_var($validated['showroom_intro_enabled'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($validated['showroom_studio_enabled'])) {
            $validated['showroom_studio_enabled'] = filter_var($validated['showroom_studio_enabled'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($validated['showroom_contact_enabled'])) {
            $validated['showroom_contact_enabled'] = filter_var($validated['showroom_contact_enabled'], FILTER_VALIDATE_BOOLEAN);
        }
        // Convert empty string to null for contact email
        if (isset($validated['showroom_contact_email']) && $validated['showroom_contact_email'] === '') {
            $validated['showroom_contact_email'] = null;
        }

        // Handle banner file upload with compression
        if ($request->hasFile('showroom_banner')) {
            // Delete old banner if exists
            if ($user->showroom_banner && Storage::disk($this->storageDisk())->exists($user->showroom_banner)) {
                Storage::disk($this->storageDisk())->delete($user->showroom_banner);
            }
            
            $path = $imageService->compressAndStore(
                $request->file('showroom_banner'),
                'banners',
                'banner'
            );
            $validated['showroom_banner'] = $path;
        } else {
            // Don't update banner if no file provided
            unset($validated['showroom_banner']);
        }

        // Auto-generate slug if enabling showroom without slug
        if ($validated['showroom_enabled'] && empty($validated['showroom_slug'])) {
            $baseSlug = Str::slug($user->company_name ?? $user->name);
            $slug = $baseSlug;
            $counter = 1;
            while (\App\Models\User::where('showroom_slug', $slug)->where('id', '!=', $user->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $validated['showroom_slug'] = $slug;
        }

        // Handle visibility change
        if (isset($validated['showroom_visibility'])) {
            $visibility = $validated['showroom_visibility'];
            
            // Generate private token if switching to private/password and no token exists
            if (in_array($visibility, ['private', 'password']) && !$user->showroom_private_token) {
                $validated['showroom_private_token'] = (string) Str::uuid();
            }
            
            // Hash password if provided
            if ($visibility === 'password' && !empty($validated['showroom_password'])) {
                $validated['showroom_password'] = Hash::make($validated['showroom_password']);
            } elseif ($visibility !== 'password') {
                // Clear password if not password-protected
                $validated['showroom_password'] = null;
            } else {
                // Don't update password if not provided
                unset($validated['showroom_password']);
            }
        } else {
            unset($validated['showroom_password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Showroom settings updated',
            'user' => $user,
            'private_link' => $user->showroom_private_token 
                ? '/s/' . $user->showroom_private_token 
                : null
        ]);
    }

    /**
     * Regenerate private token
     */
    public function regenerateToken(Request $request)
    {
        $user = auth()->user();
        $token = $user->generateShowroomToken();

        return response()->json([
            'message' => 'Private link regenerated',
            'private_link' => '/s/' . $token
        ]);
    }
}
