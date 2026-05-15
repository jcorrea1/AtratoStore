<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Repositories\SellerOrderRepository;

class SellerOrderController extends Controller
{
    public function __construct(protected SellerOrderRepository $orderRepo) {}

    public function index(Request $request): JsonResponse
    {
        $seller = $request->attributes->get('seller');
        $orders = $this->orderRepo->forSeller(
            $seller->id,
            $request->only('status'),
            $request->get('per_page', 15)
        );
        return response()->json($orders);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $seller      = $request->attributes->get('seller');
        $sellerOrder = $this->orderRepo->findForSeller($seller->id, $id);

        if (!$sellerOrder) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        return response()->json($sellerOrder);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:processing,shipped,completed',
        ]);

        $seller      = $request->attributes->get('seller');
        $sellerOrder = $this->orderRepo->findForSeller($seller->id, $id);

        if (!$sellerOrder) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        $this->orderRepo->updateStatus($sellerOrder->id, $request->status);
        return response()->json(['message' => 'Estado del pedido actualizado.']);
    }
}
