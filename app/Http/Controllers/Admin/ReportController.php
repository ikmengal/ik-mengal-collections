<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:reports.view'),
        ];
    }

    public function index(Request $request)
    {
        $from = $request->filled('from') ? $request->date('from')->startOfDay() : now()->subDays(29)->startOfDay();
        $to = $request->filled('to') ? $request->date('to')->endOfDay() : now()->endOfDay();

        $ordersQuery = Order::query()->whereBetween('created_at', [$from, $to]);
        $salesQuery = (clone $ordersQuery)->where('status', '!=', 'cancelled');

        $stats = [
            'total_sales' => (float) (clone $salesQuery)->sum('total'),
            'total_orders' => (clone $ordersQuery)->count(),
            'pending_orders' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'delivered_orders' => (clone $ordersQuery)->where('status', 'delivered')->count(),
            'cancelled_orders' => (clone $ordersQuery)->where('status', 'cancelled')->count(),
            'paid_orders' => (clone $ordersQuery)->where('payment_status', 'paid')->count(),
            'unpaid_orders' => (clone $ordersQuery)->where('payment_status', 'unpaid')->count(),
            'average_order' => (float) ((clone $salesQuery)->avg('total') ?? 0),
        ];

        $recentOrders = (clone $ordersQuery)->latest()->take(10)->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$from, $to])
            ->where('orders.status', '!=', 'cancelled')
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as qty_sold'), DB::raw('SUM(order_items.total) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty_sold')
            ->limit(10)
            ->get();

        $statusBreakdown = (clone $ordersQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $dailySales = (clone $salesQuery)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total) as total'))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.reports.index', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
            'statusBreakdown' => $statusBreakdown,
            'dailySales' => $dailySales,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ]);
    }
}
