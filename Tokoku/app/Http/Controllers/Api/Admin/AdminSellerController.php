<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;

class AdminSellerController extends Controller
{
    /** GET /api/admin/sellers – list pending/all seller applications */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $profiles = UserProfile::with('user')
            ->when($status !== 'all', fn ($q) => $q->where('approval_status', $status))
            ->paginate(20);

        return response()->json($profiles);
    }

    /** PUT /api/admin/sellers/{user}/approve */
    public function approve(Request $request, User $user)
    {
        $profile = $user->profile;

        if (! $profile) {
            return response()->json(['message' => 'No seller application found.'], 404);
        }

        $profile->update(['approval_status' => 'approved', 'rejection_reason' => null]);

        // Grant seller role
        $sellerRole = Role::where('role_name', 'seller')->first();
        if ($sellerRole && ! $user->roles()->where('role_id', $sellerRole->id)->exists()) {
            $user->roles()->attach($sellerRole->id);
        }

        return response()->json(['message' => 'Seller approved.']);
    }

    /** PUT /api/admin/sellers/{user}/reject */
    public function reject(Request $request, User $user)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $profile = $user->profile;

        if (! $profile) {
            return response()->json(['message' => 'No seller application found.'], 404);
        }

        $profile->update([
            'approval_status'  => 'rejected',
            'rejection_reason' => $request->input('reason'),
        ]);

        return response()->json(['message' => 'Seller rejected.']);
    }

    /** PUT /api/admin/sellers/{user}/suspend */
    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);

        return response()->json(['message' => 'Seller suspended.']);
    }
}
