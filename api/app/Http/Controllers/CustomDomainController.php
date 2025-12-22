<?php

namespace App\Http\Controllers;

use App\Models\CustomDomainRequest;
use Illuminate\Http\Request;

class CustomDomainController extends Controller
{
    /**
     * Get current domain request status for the user.
     */
    public function status(Request $request)
    {
        $user = $request->user();
        
        // Only enterprise users can have custom domains
        if ($user->plan !== 'enterprise') {
            return response()->json([
                'allowed' => false,
                'message' => 'Custom domains are only available for Enterprise plans'
            ]);
        }

        $domainRequest = CustomDomainRequest::where('user_id', $user->id)
            ->latest()
            ->first();

        return response()->json([
            'allowed' => true,
            'request' => $domainRequest,
        ]);
    }

    /**
     * Submit a new custom domain request.
     */
    public function request(Request $request)
    {
        $user = $request->user();
        
        // Only enterprise users can request custom domains
        if ($user->plan !== 'enterprise') {
            return response()->json([
                'error' => 'Custom domains are only available for Enterprise plans'
            ], 403);
        }

        $request->validate([
            'domain' => 'required|string|max:255|regex:/^[a-z0-9.-]+\.[a-z]{2,}$/i'
        ]);

        // Check for existing pending or active request
        $existingRequest = CustomDomainRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingRequest) {
            return response()->json([
                'error' => 'You already have a domain request in progress',
                'existing' => $existingRequest
            ], 400);
        }

        $domainRequest = CustomDomainRequest::create([
            'user_id' => $user->id,
            'domain' => strtolower($request->domain),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Domain request submitted successfully',
            'request' => $domainRequest
        ], 201);
    }
}
