<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Repositories\SellerRepository;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Repositories\SellerOrderRepository;
use Custom\Marketplace\Services\SellerService;

// ─────────────────────────────────────────────────────────────────────────────
// SellerController
// ─────────────────────────────────────────────────────────────────────────────
class SellerController extends Controller
{
    public function __construct(
        protected SellerRepository $sellerRepo,
        protected SellerService $sellerService,
    ) {}

    /** GET /api/v1/marketplace/admin/sellers  (admin) */
    public function index(Request $request): JsonResponse
    {
        $sellers = $this->sellerRepo->paginate($request->only('status', 'search'));
        return response()->json($sellers);
    }

    /** GET /api/v1/marketplace/seller/profile */
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->attributes->get('seller')->load('customer'));
    }

    /** PUT /api/v1/marketplace/seller/profile */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'shop_name'        => 'sometimes|string|max:100',
            'shop_description' => 'sometimes|string|max:1000',
            'phone'            => 'sometimes|string|max:20',
            'address'          => 'sometimes|string|max:255',
            'city'             => 'sometimes|string|max:100',
            'country'          => 'sometimes|string|size:2',
            'payout_method'    => 'sometimes|in:bank_transfer,paypal,manual',
            'payout_details'   => 'sometimes|array',
            'shop_logo'        => 'sometimes|image|max:2048',
            'shop_banner'      => 'sometimes|image|max:4096',
        ]);

        $seller  = $request->attributes->get('seller');
        $updated = $this->sellerService->updateProfile($seller, $request->all());

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'seller'  => $updated,
        ]);
    }

    /** PUT /api/v1/marketplace/admin/sellers/{id}/approve  (admin) */
    public function approve(int $id): JsonResponse
    {
        $this->sellerRepo->approve($id);
        return response()->json(['message' => 'Vendedor aprobado.']);
    }

    /** PUT /api/v1/marketplace/admin/sellers/{id}/suspend  (admin) */
    public function suspend(int $id): JsonResponse
    {
        $this->sellerRepo->suspend($id);
        return response()->json(['message' => 'Vendedor suspendido.']);
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// DashboardController
// ─────────────────────────────────────────────────────────────────────────────
class DashboardController extends Controller
{
    public function __construct(
        protected CommissionRepository $commissionRepo,
        protected SellerOrderRepository $orderRepo,
    ) {}

    /** GET /api/v1/marketplace/seller/dashboard */
    public function index(Request $request): JsonResponse
    {
        $seller  = $request->attributes->get('seller');
        $summary = $this->commissionRepo->summaryForSeller($seller->id);

        $recentOrders = $this->orderRepo
            ->forSeller($seller->id, [], 5);

        return response()->json([
            'seller'        => [
                'id'             => $seller->id,
                'shop_name'      => $seller->shop_name,
                'status'         => $seller->status,
                'total_products' => $seller->total_products,
                'total_orders'   => $seller->total_orders,
            ],
            'financials'    => $summary,
            'recent_orders' => $recentOrders,
        ]);
    }
}
