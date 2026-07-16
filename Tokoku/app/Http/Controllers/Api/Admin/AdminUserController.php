<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /** GET /api/admin/users */
    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->query('search'), fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->paginate(20);

        return response()->json($users);
    }

    /** PUT /api/admin/users/{user}/suspend */
    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);

        return response()->json(['message' => 'User suspended.']);
    }

    /** PUT /api/admin/users/{user}/activate */
    public function activate(User $user)
    {
        $user->update(['status' => 'active']);

        return response()->json(['message' => 'User activated.']);
    }
}
