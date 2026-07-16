<?php

namespace App\Models;

use App\Enums\OrderShopStatus;
use Illuminate\Database\Eloquent\Model;

class OrderShop extends Model
{
    protected $fillable = [
        'order_id',
        'seller_id',
        'courier',
        'shipping_cost',
        'tracking_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'status'        => OrderShopStatus::class,
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
