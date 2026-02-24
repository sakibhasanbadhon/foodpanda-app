<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SharedAuthController extends Controller
{
    /**
     * API Endpoint for shared login (server-to-server or ajax).
     */
    public function sharedLogin(Request $request)
    {
     
    
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
        ]);
        
        try {
            $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($request->token);
            
            if ($personalAccessToken && $personalAccessToken->tokenable) {
                $user = $personalAccessToken->tokenable;
                
                // Store in session for compatibility
                Session::put('shared_user', [
                    'email' => $user->email,
                    'name' => $user->name,
                    'id' => $user->id
                ]);
                Session::put('shared_auth_token', $request->token);
                
                // Log in automatically in standard Auth
                Auth::login($user);
                
                Session::save();
                
                Log::info('Shared login successful', ['user' => $user->email]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Logged in successfully',
                    'user' => [
                        'email' => $user->email,
                        'name' => $user->name
                    ]
                ]);
            }
            
            Log::warning('Shared login failed: Invalid token');
            return response()->json(['success' => false, 'message' => 'Invalid token'], 401);
            
        } catch (\Exception $e) {
            Log::error('Shared login exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle automatic login via redirect from Ecommerce.
     * Use this when the ecommerce app redirects the user to foodpanda.
     */
    public function sharedLoginRedirect(Request $request)
    {
        Log::info('Shared login redirect attempt', ['token' => substr($request->token, 0, 10) . '...']);

        if (!$request->has('token')) {
            Log::warning('Shared login redirect failed: No token provided');
            return redirect()->route('login')->withErrors(['error' => 'No token provided for shared login.']);
        }

        try {
            $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($request->token);
            
            if ($personalAccessToken && $personalAccessToken->tokenable) {
                $user = $personalAccessToken->tokenable;
                
                // Log in standard Auth
                Auth::login($user);
                
                // Sync session keys
                Session::put('shared_user', [
                    'email' => $user->email,
                    'name' => $user->name,
                    'id' => $user->id
                ]);
                Session::put('shared_auth_token', $request->token);
                Session::save();

                Log::info('Shared login redirect successful', ['user' => $user->email]);
                return redirect()->intended('/dashboard');
            }
        } catch (\Exception $e) {
            Log::error('Shared login redirect exception: ' . $e->getMessage());
        }

        Log::warning('Shared login redirect: Invalid or expired token');
        return redirect()->route('login')->withErrors(['error' => 'Invalid or expired shared login token.']);
    }
    
    public function sharedLogout(Request $request)
    {
        Log::info('Shared Logout request received');
        Auth::logout();
        Session::forget(['shared_user', 'shared_auth_token']);
        Session::save();
        
        return response()->json(['success' => true]);
    }
    
    public function checkAuth(Request $request)
    {
        $authenticated = Auth::check();
        
        Log::info('Auth check', [
            'authenticated' => $authenticated,
            'user' => $authenticated ? Auth::user()->email : null,
            'session_id' => Session::getId()
        ]);
        
        if ($authenticated) {
            $user = Auth::user();
            return response()->json([
                'authenticated' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ]);
        }
        
        return response()->json([
            'authenticated' => false,
            'session_id' => Session::getId()
        ], 401);
    }

    /**
     * Get the currently authenticated user (API).
     */
    public function getUser(Request $request)
    {
        if (Auth::check()) {
            return response()->json(Auth::user());
        }
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
}