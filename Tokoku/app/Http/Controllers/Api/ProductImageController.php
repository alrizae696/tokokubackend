<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    /**
     * POST /api/products/{product}/images
     * Accepts multipart/form-data.
     * Stores file via Laravel Storage facade; only the path is saved to the DB.
     */
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'image'      => 'required|image|max:5120', // max 5 MB
            'is_primary' => 'boolean',
        ]);

        $path = $request->file('image')->store('products/' . $product->id, 'public');

        $image = $product->images()->create([
            'image_url'  => $path,
            'is_primary' => $request->boolean('is_primary', false),
        ]);

        return response()->json($image, 201);
    }
}
