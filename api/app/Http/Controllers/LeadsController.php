<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    /**
     * Submit a lead (public endpoint)
     */
    public function store(Request $request, $slug)
    {
        $user = User::where('showroom_slug', $slug)
            ->where('showroom_enabled', true)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Showroom not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
            'model_id' => 'nullable|exists:models_3d,id',
        ]);

        $validated['user_id'] = $user->id;

        $lead = Lead::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Votre demande a été envoyée !',
        ], 201);
    }

    /**
     * Get all leads for authenticated user
     */
    public function index()
    {
        $leads = auth()->user()->leads()
            ->with('model:id,name')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($leads);
    }

    /**
     * Mark lead as read
     */
    public function markRead($id)
    {
        $lead = auth()->user()->leads()->find($id);

        if (!$lead) {
            return response()->json(['error' => 'Lead not found'], 404);
        }

        $lead->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a lead
     */
    public function destroy($id)
    {
        $lead = auth()->user()->leads()->find($id);

        if (!$lead) {
            return response()->json(['error' => 'Lead not found'], 404);
        }

        $lead->delete();

        return response()->json(['message' => 'Lead deleted']);
    }
}
