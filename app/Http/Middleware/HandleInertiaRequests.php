<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [...parent::share($request), 'flash' => fn () => ['success' => $request->session()->get('success'), 'error' => $request->session()->get('error')], 'cartCount' => fn () => count($request->session()->get('cart', []))];
    }
}
