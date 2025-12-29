<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Model3D;
use App\Mail\ProductQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LeadsController extends Controller
{
    /**
     * Submit a product question (public endpoint)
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
            'message' => 'required|string|max:2000',
            'model_id' => 'nullable|integer',
        ]);

        // Find the product if model_id provided
        $product = null;
        if (!empty($validated['model_id'])) {
            $product = Model3D::where('id', $validated['model_id'])
                ->where('user_id', $user->id)
                ->first();

            // Only return error if model_id was provided but product not found
            if (!$product) {
                return response()->json(['error' => 'Product not found'], 404);
            }
        }

        // Send email to showroom owner
        try {
            Mail::to($user->email)->send(new ProductQuestion($validated, $product, $user));
        } catch (\Exception $e) {
            // Log error but still return success (SMTP may not be configured)
            \Log::warning('Failed to send product question email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Votre question a été envoyée !',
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
