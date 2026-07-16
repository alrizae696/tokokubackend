<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductWholesalePrice extends Model
{
    protected $fillable = ['variant_id', 'min_qty', 'price_per_unit'];

    protected function casts(): array
    {
        return [
            'min_qty'        => 'integer',
            'price_per_unit' => 'decimal:2',
        ];
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}
