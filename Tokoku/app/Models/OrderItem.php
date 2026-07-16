<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_shop_id',
        'variant_id',
        'product_name_snapshot',
        'variant_name_snapshot',
        'price_snapshot',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price_snapshot' => 'decimal:2',
            'subtotal'       => 'decimal:2',
            'quantity'       => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function orderShop()
    {
        return $this->belongsTo(OrderShop::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
