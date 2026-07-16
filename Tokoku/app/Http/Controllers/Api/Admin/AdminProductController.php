<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    /** GET /api/admin/products – monitor all products across all shops */
    public function index(Request $request)
    {
        $products = Product::with('seller.profile', 'category')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->paginate(20);

        return response()->json($products);
    }

    /** PUT /api/admin/products/{product}/deactivate – force-deactivate a violating product */
    public function deactivate(Product $product)
    {
        $product->update(['status' => 'inactive']);

        return response()->json(['message' => 'Product deactivated.']);
    }
}
