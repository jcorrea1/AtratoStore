<?php

namespace Custom\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seller extends Model
{
    use SoftDeletes;

    protected $table = 'marketplace_sellers';

    protected $fillable = [
        'customer_id', 'shop_name', 'shop_slug', 'shop_description',
        'shop_logo', 'shop_banner', 'phone', 'address', 'city',
        'country', 'payout_method', 'payout_details', 'commission_rate', 'status',
    ];

    protected $casts = [
        'payout_details'  => 'array',
        'commission_rate' => 'decimal:2',
        'total_revenue'   => 'decimal:2',
        'pending_payout'  => 'decimal:2',
    ];

    protected $hidden = ['payout_details'];

    // ─── Relaciones ───────────────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Customer\Models\Customer::class, 'customer_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(SellerProduct::class, 'seller_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(SellerOrder::class, 'seller_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class, 'seller_id');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class, 'seller_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function getEffectiveCommissionRate(): float
    {
        return $this->commission_rate ?? config('marketplace.default_commission');
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
