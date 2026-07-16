<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /** GET /api/addresses */
    public function index(Request $request)
    {
        return response()->json($request->user()->addresses()->get());
    }

    /** POST /api/addresses */
    public function store(Request $request)
    {
        $request->validate([
            'label'          => 'nullable|string|max:100',
            'recipient_name' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'full_address'   => 'required|string',
            'city_id'        => 'required|string',
            'province_id'    => 'required|string',
            'postal_code'    => 'nullable|string|max:10',
            'is_default'     => 'boolean',
        ]);

        $address = $request->user()->addresses()->create($request->validated());

        return response()->json($address, 201);
    }
}
