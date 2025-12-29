<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class HandleCors
{
    /**
     * Handle an incoming request.
     * 
     * This middleware dynamically allows CORS for:
     * 1. Static domains from CORS_ALLOWED_ORIGINS env variable
     * 2. Verified custom domains from the database
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Handle preflight OPTIONS requests
        if ($request->getMethod() === 'OPTIONS') {
            $origin = $request->headers->get('Origin');
            if ($origin && $this->isOriginAllowed($origin)) {
                return response('', 200)
                    ->header('Access-Control-Allow-Origin', $origin)
                    ->header('Access-Control-Allow-Methods', implode(', ', config('cors.allowed_methods', ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS'])))
                    ->header('Access-Control-Allow-Headers', implode(', ', config('cors.allowed_headers', ['Content-Type', 'Authorization', 'X-Requested-With'])))
                    ->header('Access-Control-Allow-Credentials', config('cors.supports_credentials', false) ? 'true' : 'false')
                    ->header('Access-Control-Max-Age', config('cors.max_age', 0));
            }
            return response('', 200);
        }

        $response = $next($request);
        
        $origin = $request->headers->get('Origin');
        if ($origin && $this->isOriginAllowed($origin)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', implode(', ', config('cors.allowed_methods', ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS'])));
            $response->headers->set('Access-Control-Allow-Headers', implode(', ', config('cors.allowed_headers', ['Content-Type', 'Authorization', 'X-Requested-With'])));
            $response->headers->set('Access-Control-Allow-Credentials', config('cors.supports_credentials', false) ? 'true' : 'false');
        }

        return $response;
    }

    /**
     * Check if an origin is allowed (static domains or verified custom domains)
     */
    private function isOriginAllowed(string $origin): bool
    {
        // Parse origin to get domain
        $originHost = parse_url($origin, PHP_URL_HOST);
        
        if (!$originHost) {
            return false;
        }

        // Get allowed origins from config (static domains)
        $allowedOrigins = config('cors.allowed_origins', []);
        
        // Check if origin is in static list or wildcard
        if (in_array($origin, $allowedOrigins) || in_array('*', $allowedOrigins)) {
            return true;
        }
        
        // Check if it's a verified custom domain
        try {
            $isCustomDomain = DB::table('users')
                ->where('custom_domain', $originHost)
                ->where('domain_verified', true)
                ->where('showroom_enabled', true)
                ->exists();
            
            return $isCustomDomain;
        } catch (\Exception $e) {
            // If DB query fails (e.g., during migrations), log and deny
            \Log::warning('CORS check failed for custom domain: ' . $e->getMessage());
            return false;
        }
    }
}

