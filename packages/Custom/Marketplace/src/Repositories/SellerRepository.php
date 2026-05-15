<?php

namespace Custom\Marketplace\Repositories;

use Custom\Marketplace\Models\Seller;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class SellerRepository
{
    public function __construct(protected Seller $model) {}

    public function findByCustomerId(int $customerId): ?Seller
    {
        return $this->model->where('customer_id', $customerId)->first();
    }

    public function findBySlug(string $slug): ?Seller
    {
        return $this->model->where('shop_slug', $slug)->first();
    }

    public function create(array $data): Seller
    {
        $data['shop_slug'] = $this->generateUniqueSlug($data['shop_name']);

        if (config('marketplace.auto_approve_sellers')) {
            $data['status'] = 'approved';
        }

        return $this->model->create($data);
    }

    public function update(Seller $seller, array $data): Seller
    {
        if (isset($data['shop_name'])) {
            $data['shop_slug'] = $this->generateUniqueSlug($data['shop_name'], $seller->id);
        }

        $seller->update($data);
        return $seller->fresh();
    }

    public function approve(int $sellerId): bool
    {
        return (bool) $this->model->where('id', $sellerId)
            ->update(['status' => 'approved']);
    }

    public function suspend(int $sellerId): bool
    {
        return (bool) $this->model->where('id', $sellerId)
            ->update(['status' => 'suspended']);
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('customer');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('shop_name', 'like', "%{$filters['search']}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug  = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            $this->model->where('shop_slug', $slug)
                        ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                        ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}
