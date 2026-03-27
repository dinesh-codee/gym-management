<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BackendAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('access backend')) {
            return redirect()->route('welcome.home')
                ->with('error', 'You are not allowed to access the backend.');
        }

        return $next($request);
    }
}
