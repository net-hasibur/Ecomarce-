<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->is_admin) {
            return redirect()->route('admin.login')->with('error', 'Please sign in with an administrator account.');
        }

return $next($request);
    }
}
