<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->is_google_user && !$user->password_changed && !$request->is('dashboard') && !$request->is('change-password')) {
                return redirect()->route('dashboard')->with('password_change_required', true);
            }
        }
        
        return $next($request);
    }
}
