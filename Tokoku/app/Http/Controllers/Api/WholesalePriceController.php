<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class WholesalePriceController extends Controller
{
    /** POST /api/variants/{variant}/wholesale-prices */
    public function store(Request $request, ProductVariant $variant)
    {
        // TODO: authorization, FormRequest, replace existing tiers logic
        $request->validate([
            'tiers'               => 'required|array|min:1',
            'tiers.*.min_qty'     => 'required|integer|min:1',
            'tiers.*.price_per_unit' => 'required|numeric|min:0',
        ]);

        // Replace all tiers for this variant
        $variant->wholesalePrices()->delete();
        $variant->wholesalePrices()->createMany($request->input('tiers'));

        return response()->json($variant->wholesalePrices()->orderBy('min_qty')->get(), 201);
    }
}
