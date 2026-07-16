<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderShop;
use Illuminate\Http\Request;

class OrderShopController extends Controller
{
    /**
     * PUT /api/order-shops/{orderShop}/status
     * Seller updates the status of their own sub-order.
     */
    public function updateStatus(Request $request, OrderShop $orderShop)
    {
        $request->validate([
            'status'          => 'required|in:pending,processed,shipped,delivered,completed,cancelled',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        // TODO: authorization – only the seller who owns this order_shop may update it
        $orderShop->update([
            'status'          => $request->input('status'),
            'tracking_number' => $request->input('tracking_number', $orderShop->tracking_number),
        ]);

        return response()->json($orderShop);
    }
}
