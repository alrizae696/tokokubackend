<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'total_amount',
        'payment_status',
        'shipping_address',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'   => 'decimal:2',
            'payment_status' => PaymentStatus::class,
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderShops()
    {
        return $this->hasMany(OrderShop::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
