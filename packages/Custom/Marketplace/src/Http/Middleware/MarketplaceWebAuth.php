<?php

namespace Custom\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class MarketplaceWebAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::get('marketplace_token')) {
            return redirect()->route('marketplace.login')
                ->with('error', 'Debes iniciar sesión para acceder al panel.');
        }

        return $next($request);
    }
}
