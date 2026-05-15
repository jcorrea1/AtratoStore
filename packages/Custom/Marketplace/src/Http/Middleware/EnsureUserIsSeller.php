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
            return response()->json(['message' => 'Tu cuenta está pendiente de aprobación.', 'status' => 'pending'], 403);
        }

        if ($seller->status === 'suspended') {
            return response()->json(['message' => 'Tu cuenta ha sido suspendida.', 'status' => 'suspended'], 403);
        }

        $request->attributes->set('seller', $seller);
        return $next($request);
    }
}
