<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Repositories\SellerOrderRepository;

class DashboardController extends Controller
{
    public function __construct(
        protected CommissionRepository $commissionRepo,
        protected SellerOrderRepository $orderRepo,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $seller  = $request->attributes->get('seller');
        $summary = $this->commissionRepo->summaryForSeller($seller->id);

        $recentOrders = $this->orderRepo->forSeller($seller->id, [], 5);

        return response()->json([
            'seller' => [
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
