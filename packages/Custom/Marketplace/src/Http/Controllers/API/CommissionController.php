<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Services\CommissionService;

class CommissionController extends Controller
{
    public function __construct(
        protected CommissionRepository $commissionRepo,
        protected CommissionService $commissionService,
    ) {}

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

    public function summary(Request $request): JsonResponse
    {
        $seller  = $request->attributes->get('seller');
        $summary = $this->commissionRepo->summaryForSeller($seller->id);
        return response()->json($summary);
    }

    public function requestWithdrawal(Request $request): JsonResponse
    {
        $request->validate([
            'amount'         => 'required|numeric|min:1',
            'payout_method'  => 'required|in:bank_transfer,paypal,manual',
            'payout_details' => 'sometimes|array',
        ]);

        $seller = $request->attributes->get('seller');
        $result = $this->commissionService->requestWithdrawal($seller, $request->all());

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $data = $this->commissionRepo->adminPaginate(
            $request->only('status', 'seller_id'),
            $request->get('per_page', 20)
        );
        return response()->json($data);
    }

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
