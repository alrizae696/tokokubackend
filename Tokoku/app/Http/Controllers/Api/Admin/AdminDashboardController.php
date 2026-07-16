<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /** GET /api/admin/dashboard */
    public function index()
    {
        $today = now()->toDateString();

        return response()->json([
            'today_orders'             => Order::whereDate('created_at', $today)->count(),
            'today_revenue'            => Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total_amount'),
            'pending_seller_approvals' => UserProfile::where('approval_status', 'pending')->count(),
            'total_users'              => User::count(),
        ]);
    }
}
