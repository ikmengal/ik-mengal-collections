<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('coupons.view');

        if ($request->ajax()) {
            $query = Coupon::query()->select('coupons.*')->latest('id');

            if ($request->filled('status')) {
                $status = $request->string('status')->toString();
                $now = now();
                if ($status === 'active') {
                    $query->where('is_active', true)->where(function ($q) use ($now) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
                    });
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                } elseif ($status === 'expired') {
                    $query->whereNotNull('expires_at')->where('expires_at', '<', $now);
                }
            }

            if ($request->filled('type')) {
                $query->where('type', $request->string('type')->toString());
            }

            return DataTables::eloquent($query)
                ->editColumn('code', fn ($c) => '<span class="fw-semibold">' . e($c->code) . '</span>')
                ->addColumn('discount', function ($c) {
                    return $c->type === 'percent'
                        ? rtrim(rtrim(number_format((float)$c->value, 2), '0'), '.') . '%'
                        : 'PKR ' . number_format((float)$c->value, 2);
                })
                ->addColumn('usage', function ($c) {
                    $limit = $c->usage_limit ? $c->usage_limit : '∞';
                    return e($c->used_count . ' / ' . $limit);
                })
                ->addColumn('validity', function ($c) {
                    $start = $c->starts_at?->format('d M Y') ?? 'Anytime';
                    $end = $c->expires_at?->format('d M Y') ?? 'No expiry';
                    return '<div class="small">' . e($start) . ' - ' . e($end) . '</div>';
                })
                ->addColumn('status_badge', function ($c) {
                    if (! $c->is_active) return '<span class="badge bg-label-secondary">Inactive</span>';
                    if ($c->expires_at && $c->expires_at->isPast()) return '<span class="badge bg-label-danger">Expired</span>';
                    return '<span class="badge bg-label-success">Active</span>';
                })
                ->addColumn('actions', function ($c) {
                    $edit = route('admin.coupons.edit', $c);
                    $del = route('admin.coupons.destroy', $c);
                    $payload = htmlspecialchars(json_encode([
                        'id' => $c->id,
                        'code' => $c->code,
                        'type' => $c->type,
                        'value' => $c->value,
                        'min_order_amount' => $c->min_order_amount,
                        'max_discount_amount' => $c->max_discount_amount,
                        'usage_limit' => $c->usage_limit,
                        'starts_at' => $c->starts_at?->format('Y-m-d\TH:i'),
                        'expires_at' => $c->expires_at?->format('Y-m-d\TH:i'),
                        'is_active' => (bool) $c->is_active,
                        'description' => $c->description,
                        'update_url' => route('admin.coupons.update', $c),
                    ]), ENT_QUOTES, 'UTF-8');

                    $html = '<div class="d-inline-flex gap-1">';
                    if (auth()->user()?->can('coupons.view')) {
                        $show = route('admin.coupons.show', $c);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-secondary js-view-coupon" data-url="' . e($show) . '" title="View"><i class="ti ti-eye"></i></button>';
                    }
                    if (auth()->user()?->can('coupons.edit')) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-coupon" data-coupon="' . $payload . '" title="Edit"><i class="ti ti-edit"></i></button>';
                    }
                    if (auth()->user()?->can('coupons.delete')) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger delete" data-del-url="' . e($del) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['code', 'validity', 'status_badge', 'actions'])
                ->toJson();
        }

        return view('admin.coupons.index');
    }

    public function store(Request $request)
    {
        $this->authorize('coupons.create');
        $data = $this->validated($request);
        $coupon = Coupon::create($data);
        return response()->json(['message' => 'Coupon created.', 'coupon' => $coupon]);
    }

    public function show(Coupon $coupon)
    {
        $this->authorize('coupons.view');
        return response()->json([
            'coupon' => $coupon,
            'edit_url' => route('admin.coupons.edit', $coupon),
        ]);
    }

    public function edit(Coupon $coupon)
    {
        $this->authorize('coupons.edit');
        return response()->json(['coupon' => $coupon, 'update_url' => route('admin.coupons.update', $coupon)]);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $this->authorize('coupons.edit');
        $data = $this->validated($request, $coupon->id);
        $coupon->update($data);
        return response()->json(['message' => 'Coupon updated.', 'coupon' => $coupon->fresh()]);
    }

    public function destroy(Coupon $coupon)
    {
        $this->authorize('coupons.delete');
        $coupon->delete();
        return response()->json(['message' => 'Coupon deleted.']);
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code,' . ($id ?? 'NULL') . ',id'],
            'type' => ['required', 'in:fixed,percent'],
            'value' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active');
        foreach (['min_order_amount','max_discount_amount','usage_limit','starts_at','expires_at','description'] as $key) {
            if (($data[$key] ?? '') === '') $data[$key] = null;
        }
        return $data;
    }
}
