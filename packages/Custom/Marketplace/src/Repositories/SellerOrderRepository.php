<?php

namespace Custom\Marketplace\Repositories;

use Custom\Marketplace\Models\SellerOrder;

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
