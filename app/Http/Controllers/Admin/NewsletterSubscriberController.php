<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\Facades\DataTables;

class NewsletterSubscriberController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('permission:settings.manage')];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = NewsletterSubscriber::query()->select('newsletter_subscribers.*')->latest('id');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($s) => $s->is_active
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-secondary">Inactive</span>')
                ->editColumn('created_at', fn ($s) => $s->created_at?->format('d M Y, h:i A'))
                ->addColumn('actions', function ($s) {
                    $toggle = route('admin.newsletter-subscribers.toggle', $s);
                    $del = route('admin.newsletter-subscribers.destroy', $s);
                    $label = $s->is_active ? 'Deactivate' : 'Activate';
                    $icon = $s->is_active ? 'ti-user-off' : 'ti-user-check';
                    return '<div class="d-inline-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-warning js-ajax-action" data-url="' . e($toggle) . '" data-method="PATCH" data-reload-table="1" title="' . e($label) . '"><i class="ti ' . $icon . '"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this subscriber?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>'
                        . '</div>';
                })
                ->rawColumns(['is_active', 'actions'])
                ->toJson();
        }

        $stats = [
            'total' => NewsletterSubscriber::count(),
            'active' => NewsletterSubscriber::where('is_active', true)->count(),
            'inactive' => NewsletterSubscriber::where('is_active', false)->count(),
        ];

        return view('admin.newsletter-subscribers.index', compact('stats'));
    }

    public function toggle(Request $request, NewsletterSubscriber $newsletterSubscriber)
    {
        $newsletterSubscriber->update(['is_active' => ! $newsletterSubscriber->is_active]);
        if ($request->expectsJson()) {
            return response()->json(['message' => $newsletterSubscriber->is_active ? 'Subscriber activated.' : 'Subscriber deactivated.']);
        }
        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(Request $request, NewsletterSubscriber $newsletterSubscriber)
    {
        $newsletterSubscriber->delete();
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Subscriber deleted.']);
        }
        return back()->with('success', 'Subscriber deleted.');
    }
}
