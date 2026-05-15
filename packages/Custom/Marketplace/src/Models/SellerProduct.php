<?php

namespace Custom\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
