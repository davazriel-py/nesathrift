<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoostTransaction extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'product_id',
        'duration_days',
        'amount',
        'status',
        'snap_token',
        'payment_type',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'amount'        => 'integer',
            'paid_at'       => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}