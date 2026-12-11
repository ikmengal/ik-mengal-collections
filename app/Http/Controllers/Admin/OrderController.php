<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:orders.view', only: ['index', 'show', 'invoice']),
            new Middleware('permission:orders.edit', only: ['updateStatus']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::query()->select('orders.*')->latest();
            return DataTables::eloquent($query)
                ->editColumn('total', fn ($o) => 'PKR ' . number_format((float) $o->total))
                ->editColumn('status', fn ($o) => '<span class="badge bg-secondary">' . e($o->status_label) . '</span>')
                ->editColumn('created_at', fn ($o) => $o->created_at?->format('Y-m-d H:i'))
                ->addColumn('actions', function ($o) {
                    $url = route('admin.orders.show', $o);
                    return '<a href="' . e($url) . '" class="btn btn-sm btn-outline-primary rounded-0">View</a>';
                })
                ->rawColumns(['status', 'actions'])
                ->toJson();
        }

        return view('admin.orders.index');
    }

    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }


    public function invoice(Order $order)
    {
        $order->load('items');
        $pdf = Pdf::loadView('admin.orders.invoice', compact('order'))->setPaper('a4');
        $filename = 'invoice-' . ($order->order_number ?? $order->id) . '.pdf';
        return $pdf->download($filename);
    }
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,paid,refunded'],
        ]);

        $old = $order->only(['status', 'payment_status']);
        $order->update($data);

        activity()->performedOn($order)->causedBy($request->user())
            ->withProperties(['old' => $old, 'attributes' => $order->only(['status', 'payment_status'])])
            ->log('Order status updated');

        if ($request->expectsJson()) return response()->json(['message' => 'Order updated.', 'order' => $order->only(['id','status','payment_status'])]);
        return back()->with('success', 'Order updated.');
    }
}
