<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentTransactionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('payments.view');

        if ($request->ajax() && $request->boolean('stats')) {
            $q = Order::query();
            return response()->json([
                'total_amount' => (float) (clone $q)->sum('total'),
                'paid_amount' => (float) (clone $q)->where('payment_status', 'paid')->sum('total'),
                'unpaid_amount' => (float) (clone $q)->where('payment_status', 'unpaid')->sum('total'),
                'paid_count' => (clone $q)->where('payment_status', 'paid')->count(),
            ]);
        }

        if ($request->ajax()) {
            $query = Order::query()->latest();

            if ($request->filled('payment_status')) {
                $query->where('payment_status', $request->string('payment_status')->toString());
            }
            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->string('payment_method')->toString());
            }
            if ($request->filled('status')) {
                $query->where('status', $request->string('status')->toString());
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date('date_from'));
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date('date_to'));
            }
            if ($request->filled('search_term')) {
                $term = trim((string) $request->search_term);
                $query->where(function ($q) use ($term) {
                    $q->where('order_number', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('order_number', function (Order $order) {
                    $url = route('admin.orders.show', $order);
                    return '<a href="' . e($url) . '" class="fw-semibold">' . e($order->order_number) . '</a>';
                })
                ->editColumn('customer_name', function (Order $order) {
                    $email = $order->email ? '<div class="small text-muted">' . e($order->email) . '</div>' : '';
                    return '<div class="fw-semibold">' . e($order->customer_name) . '</div>' . $email;
                })
                ->editColumn('payment_method', fn (Order $order) => e(strtoupper(str_replace('_', ' ', (string) $order->payment_method))))
                ->editColumn('payment_status', function (Order $order) {
                    $map = [
                        'paid' => 'bg-label-success',
                        'unpaid' => 'bg-label-warning',
                        'failed' => 'bg-label-danger',
                        'refunded' => 'bg-label-info',
                    ];
                    $class = $map[$order->payment_status] ?? 'bg-label-secondary';
                    return '<span class="badge ' . $class . '">' . e(ucfirst((string) $order->payment_status)) . '</span>';
                })
                ->editColumn('status', function (Order $order) {
                    return '<span class="badge bg-label-primary">' . e(ucfirst((string) $order->status)) . '</span>';
                })
                ->editColumn('total', fn (Order $order) => 'PKR ' . number_format((float) $order->total, 2))
                ->editColumn('created_at', fn (Order $order) => $order->created_at?->format('d M Y h:i A'))
                ->addColumn('action', function (Order $order) {
                    $url = route('admin.orders.show', $order);
                    $html = '<div class="d-flex gap-1 justify-content-end">';
                    $html .= '<a href="' . e($url) . '" class="btn btn-sm btn-icon btn-label-primary" title="View Order"><i class="ti ti-eye"></i></a>';
                    if (auth()->user()?->can('payments.edit')) {
                        $updateUrl = route('admin.payments.update-status', $order);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-success js-edit-payment" data-url="' . e($updateUrl) . '" data-status="' . e($order->payment_status) . '" data-method="' . e($order->payment_method) . '" data-order="' . e($order->order_number) . '" title="Update Payment"><i class="ti ti-pencil"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['order_number', 'customer_name', 'payment_status', 'status', 'action'])
                ->make(true);
        }

        return view('admin.payments.index');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('payments.edit');
        $data = $request->validate([
            'payment_status' => ['required', 'in:unpaid,paid,failed,refunded'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);
        $order->payment_status = $data['payment_status'];
        if (!empty($data['payment_method'])) {
            $order->payment_method = $data['payment_method'];
        }
        $order->save();

        return response()->json(['message' => 'Payment status updated successfully.']);
    }
}
