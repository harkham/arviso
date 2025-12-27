<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;
use App\Mail\ContactMessage;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Get support email from settings, fallback to standard mail from address
        $supportEmail = Setting::where('key', 'contact_email')->value('value');
        
        if (!$supportEmail) {
            $supportEmail = config('mail.from.address');
        }

        try {
            Mail::to($supportEmail)->send(new ContactMessage($validated));
            
            return response()->json(['message' => 'Message sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to send message'], 500);
        }
    }
}
