<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    /**
     * GET /api/admin/reports/sales
     * Overall & per-shop sales summary.
     *
     * Query params:
     *   - from  (date, default: first day of current month)
     *   - to    (date, default: today)
     *   - seller_id (optional, filter to one seller)
     */
    public function sales(Request $request)
    {
        $from     = $request->query('from', now()->startOfMonth()->toDateString());
        $to       = $request->query('to', now()->toDateString());
        $sellerId = $request->query('seller_id');

        // TODO: detailed report query – group by seller, sum revenue, count orders
        return response()->json([
            'from'      => $from,
            'to'        => $to,
            'message'   => 'TODO: implement detailed sales aggregation query.',
        ]);
    }
}
