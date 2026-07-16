<?php

namespace App\Models;

use App\Enums\PaymentTransactionStatus;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'merchant_order_id',
        'duitku_reference',
        'payment_method_code',
        'payment_method_name',
        'amount',
        'status',
        'va_number',
        'paid_at',
        'expired_at',
        'raw_callback_payload',
    ];

    protected function casts(): array
    {
        return [
            'amount'               => 'decimal:2',
            'status'               => PaymentTransactionStatus::class,
            'paid_at'              => 'datetime',
            'expired_at'           => 'datetime',
            'raw_callback_payload' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
