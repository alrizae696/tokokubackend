<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /** POST /api/orders – checkout */
    public function store(Request $request)
    {
        // TODO: full checkout logic:
        //   1. Validate cart not empty
        //   2. Resolve wholesale pricing per item
        //   3. Split cart items by seller → create order_shops
        //   4. Snapshot product/variant name & price into order_items
        //   5. Sum totals (items + all shipping costs)
        //   6. Create Order + OrderShops + OrderItems in a DB transaction

        return response()->json(['message' => 'TODO: implement checkout logic.'], 501);
    }

    /** GET /api/orders */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('orderShops.items', 'payment')
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }

    /** GET /api/orders/{order} */
    public function show(Request $request, Order $order)
    {
        // TODO: policy – user may only view own orders
        return response()->json($order->load('orderShops.items.variant', 'payment'));
    }
}
