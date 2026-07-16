<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * POST /api/seller/apply
     * Buyer submits a seller application.
     */
    public function apply(Request $request)
    {
        // TODO: detailed validation + file upload for identity_doc
        $user = $request->user();

        if ($user->profile) {
            return response()->json(['message' => 'Application already submitted.'], 409);
        }

        $profile = $user->profile()->create([
            'shop_name'       => $request->input('shop_name'),
            'address'         => $request->input('address'),
            'origin_city_id'  => $request->input('origin_city_id'),
            'identity_doc'    => null, // TODO: handle file upload
            'approval_status' => 'pending',
        ]);

        return response()->json(['message' => 'Application submitted.', 'profile' => $profile], 201);
    }
}
