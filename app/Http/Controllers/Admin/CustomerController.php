<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:customers.view'),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Order::query()->select('email', DB::raw('MAX(customer_name) as customer_name'), DB::raw('MAX(phone) as phone'), DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(total) as total_spent'), DB::raw('MAX(created_at) as last_order_at'))->groupBy('email');
            return DataTables::of($q)
                ->editColumn('total_spent', fn ($r) => 'PKR ' . number_format((float) $r->total_spent))
                ->editColumn('last_order_at', fn ($r) => \Carbon\Carbon::parse($r->last_order_at)->format('Y-m-d'))
                ->addColumn('actions', fn ($r) => '<a href="' . route('admin.customers.show', urlencode($r->email)) . '" class="btn btn-sm btn-outline-primary rounded-0">View</a>')
                ->rawColumns(['actions'])->toJson();
        }
        return view('admin.customers.index');
    }

    public function show(string $customer)
    {
        $email = urldecode($customer);
        $orders = Order::where('email', $email)->latest()->with('items')->get();
        abort_if($orders->isEmpty(), 404);
        $summary = ['name' => $orders->first()->customer_name, 'email' => $email, 'phone' => $orders->first()->phone, 'orders_count' => $orders->count(), 'total_spent' => $orders->sum('total')];
        $customerCards = \App\Models\CustomerCard::where('email', $email)->latest()->get();
        return view('admin.customers.show', compact('orders', 'summary', 'customerCards'));
    }
}
