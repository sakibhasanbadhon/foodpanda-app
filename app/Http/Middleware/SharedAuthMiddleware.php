<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class SharedAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        
        if (Auth::check()) {
            Log::info('User already authenticated');
            return $next($request);
        }

        // 2. Check for token in Request (from browser redirect) or Cookie
        $token = $request->query('token') ?: $request->cookie('shared_auth_token');
        

        if ($token) {
            try {
                $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
                
                if ($personalAccessToken) {
                    if ($personalAccessToken->tokenable) {
                        $user = $personalAccessToken->tokenable;
                        
                        // Log in standard Auth
                        Auth::login($user);
                        
                        // Sync session keys for compatibility
                        Session::put('shared_user', [
                            'email' => $user->email,
                            'name' => $user->name,
                            'id' => $user->id
                        ]);
                        Session::put('shared_auth_token', $token);
                        Session::save();
                        
                        // Optional: Clean the URL by removing the token
                        if ($request->has('token')) {
                            Log::info('Redirecting to clean URL');
                            return redirect($request->fullUrlWithoutQuery('token'));
                        }
                    } else {
                        Log::warning('Token exists but tokenable user not found');
                    }
                } else {
                    Log::warning('Token not found in database/invalid');
                }
            } catch (\Exception $e) {
                Log::error('Silent auto-login failed: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString()
                ]);
            }
        } else {
            Log::info('No token found in request or cookie');
        }

        return $next($request);
    }
}