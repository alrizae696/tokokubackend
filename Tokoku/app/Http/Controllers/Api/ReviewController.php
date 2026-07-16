<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * POST /api/reviews
     * Buyer creates a review from a COMPLETED order item (verified purchase).
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'nullable|string|max:2000',
        ]);

        // TODO: verify the order_item belongs to requesting user, status = completed, no existing review
        $orderItem = OrderItem::findOrFail($request->input('order_item_id'));

        $review = Review::create([
            'order_item_id' => $orderItem->id,
            'user_id'       => $request->user()->id,
            'variant_id'    => $orderItem->variant_id,
            'rating'        => $request->input('rating'),
            'comment'       => $request->input('comment'),
        ]);

        return response()->json($review, 201);
    }

    /**
     * GET /api/products/{product}/reviews
     */
    public function index(Product $product)
    {
        $reviews = Review::whereHas('variant', fn ($q) => $q->where('product_id', $product->id))
            ->with('user')
            ->latest()
            ->paginate(15);

        return response()->json($reviews);
    }
}
