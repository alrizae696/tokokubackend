<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /** GET /api/admin/orders – all orders across all shops */
    public function index(Request $request)
    {
        $orders = Order::with('user', 'orderShops.seller', 'payment')
            ->when($request->query('payment_status'), fn ($q, $s) => $q->where('payment_status', $s))
            ->latest()
            ->paginate(20);

        return response()->json($orders);
    }

    /** GET /api/admin/orders/{order} */
    public function show(Order $order)
    {
        return response()->json(
            $order->load('user', 'orderShops.items.variant', 'orderShops.seller', 'payment')
        );
    }
}
