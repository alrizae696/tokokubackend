<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkir) {}

    /** GET /api/shipping/cities */
    public function cities(Request $request)
    {
        $cities = $this->rajaOngkir->getCities($request->query('province_id'));

        return response()->json($cities);
    }

    /**
     * POST /api/shipping/cost
     *
     * Body: { origin_city_id, destination_city_id, weight, courier }
     */
    public function cost(Request $request)
    {
        $request->validate([
            'origin_city_id'      => 'required|string',
            'destination_city_id' => 'required|string',
            'weight'              => 'required|integer|min:1',
            'courier'             => 'required|in:jne,tiki,pos',
        ]);

        $result = $this->rajaOngkir->getCost(
            $request->input('origin_city_id'),
            $request->input('destination_city_id'),
            $request->input('weight'),
            $request->input('courier'),
        );

        return response()->json($result);
    }
}
