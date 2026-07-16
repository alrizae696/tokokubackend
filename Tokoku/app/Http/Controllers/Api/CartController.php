<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** GET /api/cart */
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->with('items.variant.product')->first();

        return response()->json($cart);
    }

    /** POST /api/cart  – add or update item */
    public function addItem(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = $request->user()->cart()->firstOrCreate([]);

        $item = $cart->items()->updateOrCreate(
            ['variant_id' => $request->input('variant_id')],
            ['quantity'   => $request->input('quantity')]
        );

        return response()->json($item, 201);
    }

    /** PUT /api/cart/{item} – update quantity */
    public function updateItem(Request $request, int $itemId)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = $request->user()->cart;
        $item = $cart->items()->findOrFail($itemId);
        $item->update(['quantity' => $request->input('quantity')]);

        return response()->json($item);
    }

    /** DELETE /api/cart/{item} – remove item */
    public function removeItem(Request $request, int $itemId)
    {
        $cart = $request->user()->cart;
        $cart->items()->findOrFail($itemId)->delete();

        return response()->json(null, 204);
    }
}
