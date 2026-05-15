<?php

namespace Custom\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class MarketplaceWebGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si ya tiene sesión activa, redirigir al dashboard
        if (Session::get('marketplace_token')) {
            return redirect()->route('marketplace.dashboard');
        }

        return $next($request);
    }
}
