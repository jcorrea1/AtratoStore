<?php

namespace Custom\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    protected $table = 'marketplace_withdrawals';

    protected $fillable = [
        'seller_id', 'amount', 'payout_method',
        'payout_details', 'status', 'admin_notes', 'processed_at',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'payout_details' => 'array',
        'processed_at'   => 'datetime',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }
}
