<?php

namespace Custom\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// ─────────────────────────────────────────────────────────────────────────────
// SellerProduct
// ─────────────────────────────────────────────────────────────────────────────
class SellerProduct extends Model
{
    protected $table = 'marketplace_seller_products';

    protected $fillable = [
        'seller_id', 'product_id', 'status',
        'rejection_reason', 'seller_price', 'seller_stock',
    ];

    protected $casts = [
        'seller_price' => 'decimal:2',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Product\Models\Product::class, 'product_id');
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// SellerOrder
// ─────────────────────────────────────────────────────────────────────────────
class SellerOrder extends Model
{
    protected $table = 'marketplace_seller_orders';

    protected $fillable = [
        'seller_id', 'order_id', 'seller_total',
        'commission_amount', 'payout_amount', 'status',
    ];

    protected $casts = [
        'seller_total'      => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'payout_amount'     => 'decimal:2',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Sales\Models\Order::class, 'order_id');
    }

    public function commission()
    {
        return $this->hasOne(Commission::class, 'seller_order_id');
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Commission
// ─────────────────────────────────────────────────────────────────────────────
class Commission extends Model
{
    protected $table = 'marketplace_commissions';

    protected $fillable = [
        'seller_id', 'seller_order_id', 'type',
        'gross_amount', 'commission_rate', 'commission_amount',
        'net_amount', 'status', 'transaction_reference', 'notes', 'paid_at',
    ];

    protected $casts = [
        'gross_amount'      => 'decimal:2',
        'commission_rate'   => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_amount'        => 'decimal:2',
        'paid_at'           => 'datetime',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    public function sellerOrder(): BelongsTo
    {
        return $this->belongsTo(SellerOrder::class, 'seller_order_id');
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Withdrawal
// ─────────────────────────────────────────────────────────────────────────────
class Withdrawal extends Model
{
    protected $table = 'marketplace_withdrawals';

    protected $fillable = [
        'seller_id', 'amount', 'payout_method',
        'payout_details', 'status', 'admin_notes', 'processed_at',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'payout_details'=> 'array',
        'processed_at'  => 'datetime',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }
}
