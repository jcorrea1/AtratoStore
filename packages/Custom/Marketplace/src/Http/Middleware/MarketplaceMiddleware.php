<?php

namespace Custom\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Custom\Marketplace\Repositories\SellerRepository;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSeller
{
    public function __construct(protected SellerRepository $sellerRepo) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }

        $seller = $this->sellerRepo->findByCustomerId($user->id);

        if (!$seller) {
            return response()->json(['message' => 'No tienes una cuenta de vendedor.'], 403);
        }

        if ($seller->status === 'pending') {
            return response()->json([
                'message' => 'Tu cuenta de vendedor está pendiente de aprobación.',
                'status'  => 'pending',
            ], 403);
        }

        if ($seller->status === 'suspended') {
            return response()->json([
                'message' => 'Tu cuenta de vendedor ha sido suspendida.',
                'status'  => 'suspended',
            ], 403);
        }

        // Inyectar seller en el request para los controllers
        $request->merge(['_seller' => $seller]);
        $request->attributes->set('seller', $seller);

        return $next($request);
    }
}

// ─────────────────────────────────────────────────────────────────────────────

namespace Custom\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Bagisto usa el guard 'admin' para administradores
        if (!$user || !$request->user('admin')) {
            return response()->json(['message' => 'Acceso restringido a administradores.'], 403);
        }

        return $next($request);
    }
}
