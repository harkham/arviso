<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // Handle logo file upload
        if ($request->hasFile('company_logo')) {
            // Delete old logo if exists
            if ($user->company_logo && Storage::disk('public')->exists($user->company_logo)) {
                Storage::disk('public')->delete($user->company_logo);
            }
            
            $path = $request->file('company_logo')->store('logos', 'public');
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
}
