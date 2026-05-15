<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Repositories\SellerOrderRepository;
use Custom\Marketplace\Services\CommissionService;

// ─────────────────────────────────────────────────────────────────────────────
// SellerOrderController
// ─────────────────────────────────────────────────────────────────────────────
class SellerOrderController extends Controller
{
    public function __construct(protected SellerOrderRepository $orderRepo) {}

    /** GET /api/v1/marketplace/seller/orders */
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

    /** GET /api/v1/marketplace/seller/orders/{id} */
    public function show(Request $request, int $id): JsonResponse
    {
        $seller      = $request->attributes->get('seller');
        $sellerOrder = $this->orderRepo->findForSeller($seller->id, $id);

        if (!$sellerOrder) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        return response()->json($sellerOrder);
    }

    /** PUT /api/v1/marketplace/seller/orders/{id}/status */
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

// ─────────────────────────────────────────────────────────────────────────────
// CommissionController
// ─────────────────────────────────────────────────────────────────────────────
class CommissionController extends Controller
{
    public function __construct(
        protected CommissionRepository $commissionRepo,
        protected CommissionService $commissionService,
    ) {}

    /** GET /api/v1/marketplace/seller/commissions */
    public function index(Request $request): JsonResponse
    {
        $seller = $request->attributes->get('seller');
        $data   = $this->commissionRepo->forSeller(
            $seller->id,
            $request->only('status', 'type'),
            $request->get('per_page', 15)
        );

        return response()->json($data);
    }

    /** GET /api/v1/marketplace/seller/commissions/summary */
    public function summary(Request $request): JsonResponse
    {
        $seller  = $request->attributes->get('seller');
        $summary = $this->commissionRepo->summaryForSeller($seller->id);

        return response()->json($summary);
    }

    /** POST /api/v1/marketplace/seller/commissions/withdraw */
    public function requestWithdrawal(Request $request): JsonResponse
    {
        $request->validate([
            'amount'         => 'required|numeric|min:1',
            'payout_method'  => 'required|in:bank_transfer,paypal,manual',
            'payout_details' => 'sometimes|array',
        ]);

        $seller = $request->attributes->get('seller');
        $result = $this->commissionService->requestWithdrawal($seller, $request->all());

        $status = $result['success'] ? 200 : 422;

        return response()->json($result, $status);
    }

    /** GET /api/v1/marketplace/admin/commissions  (admin) */
    public function adminIndex(Request $request): JsonResponse
    {
        $data = $this->commissionRepo->adminPaginate(
            $request->only('status', 'seller_id'),
            $request->get('per_page', 20)
        );

        return response()->json($data);
    }

    /** PUT /api/v1/marketplace/admin/commissions/{id}/pay  (admin) */
    public function markAsPaid(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'transaction_reference' => 'required|string|max:100',
        ]);

        $commission = $this->commissionRepo->markAsPaid($id, $request->transaction_reference);

        return response()->json([
            'message'    => 'Comisión marcada como pagada.',
            'commission' => $commission,
        ]);
    }
}
