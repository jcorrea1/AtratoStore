<?php

namespace Custom\Marketplace\Repositories;

use Custom\Marketplace\Models\Commission;
use Custom\Marketplace\Models\SellerOrder;
use Custom\Marketplace\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

// ─────────────────────────────────────────────────────────────────────────────
// SellerOrderRepository
// ─────────────────────────────────────────────────────────────────────────────
class SellerOrderRepository
{
    public function __construct(protected SellerOrder $model) {}

    public function create(array $data): SellerOrder
    {
        return $this->model->create($data);
    }

    public function forSeller(int $sellerId, array $filters = [], int $perPage = 15)
    {
        $query = $this->model
            ->with('order')
            ->where('seller_id', $sellerId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findForSeller(int $sellerId, int $sellerOrderId): ?SellerOrder
    {
        return $this->model
            ->where('seller_id', $sellerId)
            ->where('id', $sellerOrderId)
            ->with('order.items', 'commission')
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return (bool) $this->model->where('id', $id)->update(['status' => $status]);
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// CommissionRepository
// ─────────────────────────────────────────────────────────────────────────────
class CommissionRepository
{
    public function __construct(
        protected Commission $commissionModel,
        protected Withdrawal $withdrawalModel,
    ) {}

    public function create(array $data): Commission
    {
        return $this->commissionModel->create($data);
    }

    public function forSeller(int $sellerId, array $filters = [], int $perPage = 15)
    {
        $query = $this->commissionModel
            ->where('seller_id', $sellerId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->latest()->paginate($perPage);
    }

    /** Resumen financiero del vendedor */
    public function summaryForSeller(int $sellerId): array
    {
        $rows = $this->commissionModel
            ->where('seller_id', $sellerId)
            ->select(
                DB::raw('SUM(gross_amount) as total_gross'),
                DB::raw('SUM(commission_amount) as total_commission'),
                DB::raw('SUM(net_amount) as total_net'),
                DB::raw('SUM(CASE WHEN status = "paid" THEN net_amount ELSE 0 END) as total_paid'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN net_amount ELSE 0 END) as pending_payout'),
            )
            ->first();

        return [
            'total_gross'      => round($rows->total_gross ?? 0, 2),
            'total_commission' => round($rows->total_commission ?? 0, 2),
            'total_net'        => round($rows->total_net ?? 0, 2),
            'total_paid'       => round($rows->total_paid ?? 0, 2),
            'pending_payout'   => round($rows->pending_payout ?? 0, 2),
        ];
    }

    public function markAsPaid(int $commissionId, string $reference): Commission
    {
        $commission = $this->commissionModel->findOrFail($commissionId);
        $commission->update([
            'status'                => 'paid',
            'paid_at'               => now(),
            'transaction_reference' => $reference,
        ]);
        return $commission->fresh();
    }

    public function createWithdrawal(int $sellerId, array $data): Withdrawal
    {
        return $this->withdrawalModel->create([
            'seller_id'      => $sellerId,
            'amount'         => $data['amount'],
            'payout_method'  => $data['payout_method'],
            'payout_details' => $data['payout_details'] ?? [],
            'status'         => 'requested',
        ]);
    }

    public function adminPaginate(array $filters = [], int $perPage = 20)
    {
        $query = $this->commissionModel->with('seller');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['seller_id'])) {
            $query->where('seller_id', $filters['seller_id']);
        }

        return $query->latest()->paginate($perPage);
    }
}
