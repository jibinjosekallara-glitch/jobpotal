<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserTypeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  $type
     */
    public function handle(Request $request, Closure $next, ?string $type = null): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        // Check user type if parameter is passed
        if ($type && $user->usertype != $type) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
