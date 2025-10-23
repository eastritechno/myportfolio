<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check()) {
            return redirect()->route('filament.admin.auth.login');
        }

        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }

        return $next($request);
    }
}
