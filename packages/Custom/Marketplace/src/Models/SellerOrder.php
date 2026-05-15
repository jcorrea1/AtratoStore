<?php

namespace Custom\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function commission(): HasOne
    {
        return $this->hasOne(Commission::class, 'seller_order_id');
    }
}
