<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    /** POST /api/products/{product}/variants */
    public function store(Request $request, Product $product)
    {
        // TODO: authorization, FormRequest
        $variant = $product->variants()->create([
            'variant_name' => $request->input('variant_name'),
            'sku'          => $request->input('sku'),
            'price'        => $request->input('price'),
            'stock'        => $request->input('stock', 0),
            'weight'       => $request->input('weight'),
        ]);

        return response()->json($variant, 201);
    }

    /** PUT /api/variants/{variant} */
    public function update(Request $request, ProductVariant $variant)
    {
        // TODO: authorization
        $variant->update($request->only(['variant_name', 'sku', 'price', 'stock', 'weight']));

        return response()->json($variant);
    }
}
