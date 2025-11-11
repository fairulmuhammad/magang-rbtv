<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EditorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            // Redirect to Filament login page
            return redirect('/admin/login');
        }

        // Check if user is admin or editor
        if (!Auth::user()->isAdmin() && !Auth::user()->isEditor()) {
            abort(403, 'Access denied. Editor privileges required.');
        }

        return $next($request);
    }
}
