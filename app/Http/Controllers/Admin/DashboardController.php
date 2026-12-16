<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = (float) Order::whereNotIn('status', ['cancelled'])->sum('total');
        $monthRevenue = (float) Order::whereNotIn('status', ['cancelled'])->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
        $ordersCount = Order::count();
        $productsCount = Product::count();
        $customersCount = Order::distinct('email')->count('email');
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $topProducts = DB::table('order_items')
            ->leftJoin('products', 'products.name', '=', 'order_items.product_name')
            ->leftJoin('product_images', function ($join) {
                $join->on('product_images.product_id', '=', 'products.id')
                    ->where('product_images.is_primary', true);
            })
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as qty_sold'), DB::raw('SUM(order_items.total) as revenue'), DB::raw('MAX(product_images.image_path) as image_path'))
            ->groupBy('order_items.product_name')->orderByDesc('qty_sold')->limit(6)->get();

        $recentOrders = Order::latest()->take(8)->get();
        $recentTransactions = Order::latest()->take(7)->get();
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $monthLabels = $months->map(fn ($d) => $d->format('M'))->values();
        $monthlySales = $months->map(fn ($d) => (float) Order::whereNotIn('status',['cancelled'])->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->sum('total'))->values();
        $monthlyOrders = $months->map(fn ($d) => (int) Order::whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count())->values();
        $monthlyExpenses = $months->map(fn ($d) => (float) Order::where('status','cancelled')->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->sum('total'))->values();

        // Day-wise (Mon-Sun) for Earning Reports
        $weekStart = now()->startOfWeek();
        $weekDays = collect(range(0, 6))->map(fn ($i) => $weekStart->copy()->addDays($i));
        $earningLabels = collect(['Mo','Tu','We','Th','Fr','Sa','Su']);
        $earningSeries = $weekDays->map(fn ($d) => (float) Order::whereNotIn('status',['cancelled'])->whereDate('created_at', $d->toDateString())->sum('total'))->values();

        $categorySales = DB::table('order_items')
            ->leftJoin('products','products.id','=','order_items.product_id')
            ->leftJoin('categories','categories.id','=','products.category_id')
            ->selectRaw("COALESCE(categories.name,'Uncategorized') as label, SUM(order_items.quantity) as value")
            ->groupBy('label')->orderByDesc('value')->limit(4)->get();
        $leadLabels = $categorySales->pluck('label')->values();
        $leadSeries = $categorySales->pluck('value')->map(fn($v)=>(int)$v)->values();
        if ($leadSeries->isEmpty()) { $leadLabels = collect(['No Data']); $leadSeries = collect([1]); }

        $expensesPercent = $ordersCount > 0 ? (int) round(($pendingOrders / max($ordersCount,1)) * 100) : 0;

        $lastMonthRevenue = (float) Order::whereNotIn('status', ['cancelled'])
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');
        $profitPercent = $lastMonthRevenue > 0 ? round((($monthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;
        $newCustomersThisMonth = Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->distinct('email')->count('email');
        $totalIncome = (float) Order::whereNotIn('status', ['cancelled'])->where('payment_status','paid')->sum('total');
        $totalExpenses = (float) Order::where('status','cancelled')->sum('total');
        $weeklyEarningTotal = (float) $earningSeries->sum();

        $payload = compact(
            'totalRevenue','monthRevenue','ordersCount','productsCount','customersCount',
            'pendingOrders','completedOrders','cancelledOrders','topProducts','recentOrders','recentTransactions','statusCounts',
            'monthLabels','monthlySales','monthlyOrders','monthlyExpenses','leadLabels','leadSeries','expensesPercent',
            'earningLabels','earningSeries','lastMonthRevenue','profitPercent','newCustomersThisMonth','totalIncome','totalExpenses','weeklyEarningTotal'
        );

        if (request()->ajax()) {
            return response()->json([
                'stats' => [
                    'totalRevenue' => $totalRevenue,
                    'monthRevenue' => $monthRevenue,
                    'ordersCount' => $ordersCount,
                    'productsCount' => $productsCount,
                    'customersCount' => $customersCount,
                    'pendingOrders' => $pendingOrders,
                    'completedOrders' => $completedOrders,
                    'cancelledOrders' => $cancelledOrders,
                    'newCustomersThisMonth' => $newCustomersThisMonth,
                    'totalIncome' => $totalIncome,
                    'totalExpenses' => $totalExpenses,
                    'profitPercent' => $profitPercent,
                ],
                'charts' => [
                    'expensesPercent' => $expensesPercent,
                    'pendingOrders' => $pendingOrders,
                    'completedOrders' => $completedOrders,
                    'ordersCount' => $ordersCount,
                    'leadLabels' => $leadLabels,
                    'leadSeries' => $leadSeries,
                    'earningSeries' => $earningSeries,
                    'earningLabels' => $earningLabels,
                    'monthlySales' => $monthlySales,
                    'monthlyExpenses' => $monthlyExpenses,
                    'monthLabels' => $monthLabels,
                ],
            ]);
        }

        $payload['quickAlerts'] = [
            'pending_reviews' => \App\Models\Review::where('is_approved', false)->count(),
            'unpaid_orders' => \App\Models\Order::where('payment_status', 'unpaid')->count(),
            'low_stock' => \App\Models\Product::where('is_active', true)->where('stock', '<=', 5)->count(),
            'active_coupons' => \App\Models\Coupon::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', $payload);
    }
}
