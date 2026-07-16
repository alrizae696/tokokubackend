<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'order_item_id',
        'user_id',
        'variant_id',
        'rating',
        'comment',
        'images',
        'seller_reply',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'images' => 'array', // JSON array of image paths
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}
