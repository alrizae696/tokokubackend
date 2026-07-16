<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** GET /api/products */
    public function index(Request $request)
    {
        // TODO: filtering, search, pagination
        $products = Product::with('primaryImage', 'variants')
            ->where('status', 'active')
            ->paginate(20);

        return response()->json($products);
    }

    /** GET /api/products/{id} */
    public function show(Product $product)
    {
        return response()->json(
            $product->load('variants.wholesalePrices', 'images', 'category', 'seller.profile')
        );
    }

    /** POST /api/products */
    public function store(Request $request)
    {
        // TODO: FormRequest + slug generation
        $product = Product::create([
            'seller_id'   => $request->user()->id,
            'category_id' => $request->input('category_id'),
            'name'        => $request->input('name'),
            'slug'        => \Illuminate\Support\Str::slug($request->input('name')),
            'description' => $request->input('description'),
            'status'      => 'active',
        ]);

        return response()->json($product, 201);
    }

    /** PUT /api/products/{id} */
    public function update(Request $request, Product $product)
    {
        if ($product->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'You do not own this product.'], 403);
        }

        // TODO: FormRequest
        $product->update($request->only(['category_id', 'name', 'description', 'status']));

        return response()->json($product);
    }

    /** DELETE /api/products/{id} */
    public function destroy(Request $request, Product $product)
    {
        if ($product->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'You do not own this product.'], 403);
        }

        $product->delete();

        return response()->json(null, 204);
    }
}