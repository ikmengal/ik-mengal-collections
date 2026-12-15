<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->user()->notifications()->latest();
            return DataTables::of($query)
                ->addColumn('checkbox', function ($n) {
                    return '<input type="checkbox" class="form-check-input row-select" value="' . e($n->id) . '">';
                })
                ->addColumn('message', function ($n) {
                    $data = $n->data ?? [];
                    $msg = e($data['message'] ?? 'Notification');
                    $url = $data['url'] ?? null;
                    $badge = $n->read_at ? '' : ' <span class="badge bg-label-primary ms-1">New</span>';
                    if ($url) {
                        return '<a href="' . e($url) . '" class="fw-medium text-body">' . $msg . '</a>' . $badge;
                    }
                    return '<span class="fw-medium">' . $msg . '</span>' . $badge;
                })
                ->addColumn('customer', function ($n) {
                    $data = $n->data ?? [];
                    $name = $data['customer_name'] ?? '-';
                    $total = isset($data['total']) ? 'PKR ' . number_format((float) $data['total']) : '';
                    return e($name) . ($total ? '<div class="small text-muted">' . e($total) . '</div>' : '');
                })
                ->addColumn('type', function ($n) {
                    $data = $n->data ?? [];
                    return !empty($data['order_id']) ? '<span class="badge bg-label-info">Order</span>' : '<span class="badge bg-label-secondary">General</span>';
                })
                ->addColumn('status', function ($n) {
                    return $n->read_at
                        ? '<span class="badge bg-label-success">Read</span>'
                        : '<span class="badge bg-label-warning">Unread</span>';
                })
                ->editColumn('created_at', function ($n) {
                    return $n->created_at?->format('d M Y, h:i A');
                })
                ->addColumn('actions', function ($n) {
                    $data = $n->data ?? [];
                    $url = $data['url'] ?? null;
                    $payload = htmlspecialchars(json_encode([
                        'id' => $n->id,
                        'message' => $data['message'] ?? 'Notification',
                        'customer_name' => $data['customer_name'] ?? null,
                        'total' => $data['total'] ?? null,
                        'order_number' => $data['order_number'] ?? null,
                        'url' => $url,
                        'created_at' => $n->created_at?->format('d M Y, h:i A'),
                        'read_at' => $n->read_at?->format('d M Y, h:i A'),
                        'type' => !empty($data['order_id']) ? 'Order' : 'General',
                    ]), ENT_QUOTES, 'UTF-8');

                    $viewBtn = $url
                        ? '<a href="' . e($url) . '" class="btn btn-sm btn-icon btn-label-primary" title="View"><i class="ti ti-eye"></i></a>'
                        : '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-view-notification" data-notification="' . $payload . '" title="View"><i class="ti ti-eye"></i></button>';

                    $deleteBtn = '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-delete-notification" data-id="' . e($n->id) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    return '<div class="d-flex gap-1">' . $viewBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['checkbox', 'message', 'customer', 'type', 'status', 'actions'])
                ->make(true);
        }

        $request->user()->unreadNotifications->markAsRead();
        return view('admin.notifications.index');
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();
        if ($request->expectsJson()) return response()->json(['message' => 'Notifications marked as read.']);
        return back();
    }

    public function markRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $url = $notification->data['url'] ?? route('admin.dashboard');
        if ($request->expectsJson()) return response()->json(['message' => 'Notification marked as read.', 'redirect' => $url]);
        return redirect($url);
    }

    public function destroy(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->delete();
        return response()->json(['message' => 'Notification deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['string'],
        ])['ids'];

        $count = $request->user()->notifications()->whereIn('id', $ids)->delete();
        return response()->json(['message' => $count . ' notification(s) deleted.']);
    }
}
