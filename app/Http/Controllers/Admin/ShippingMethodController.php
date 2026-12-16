<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ShippingMethodController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('shipping_methods.view');

        if ($request->ajax()) {
            $query = ShippingMethod::query()->latest();

            if ($request->filled('status')) {
                $query->where('is_active', $request->string('status')->toString() === 'active');
            }
            if ($request->filled('search_term')) {
                $term = trim((string) $request->search_term);
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('cost', fn (ShippingMethod $m) => 'PKR ' . number_format((float) $m->cost, 2))
                ->editColumn('free_shipping_min', fn (ShippingMethod $m) => $m->free_shipping_min !== null ? 'PKR ' . number_format((float) $m->free_shipping_min, 2) : '-')
                ->addColumn('status_badge', fn (ShippingMethod $m) => $m->is_active
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-secondary">Inactive</span>')
                ->addColumn('action', function (ShippingMethod $m) {
                    $html = '<div class="d-flex gap-1 justify-content-end">';
                    if (auth()->user()?->can('shipping_methods.edit')) {
                        $edit = route('admin.shipping-methods.edit', $m);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-shipping" data-url="' . e($edit) . '" title="Edit"><i class="ti ti-edit"></i></button>';
                    }
                    if (auth()->user()?->can('shipping_methods.delete')) {
                        $del = route('admin.shipping-methods.destroy', $m);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger delete" data-del-url="' . e($del) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        return view('admin.shipping-methods.index');
    }

    public function store(Request $request)
    {
        $this->authorize('shipping_methods.create');
        $data = $this->validated($request);
        ShippingMethod::create($data);
        return response()->json(['message' => 'Shipping method created successfully.']);
    }

    public function edit(ShippingMethod $shipping_method)
    {
        $this->authorize('shipping_methods.edit');
        return response()->json($shipping_method);
    }

    public function update(Request $request, ShippingMethod $shipping_method)
    {
        $this->authorize('shipping_methods.edit');
        $data = $this->validated($request, $shipping_method->id);
        $shipping_method->update($data);
        return response()->json(['message' => 'Shipping method updated successfully.']);
    }

    public function destroy(ShippingMethod $shipping_method)
    {
        $this->authorize('shipping_methods.delete');
        $shipping_method->delete();
        return response()->json(['message' => 'Shipping method deleted successfully.']);
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:80', Rule::unique('shipping_methods', 'code')->ignore($id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'cost' => ['required', 'numeric', 'min:0'],
            'free_shipping_min' => ['nullable', 'numeric', 'min:0'],
            'estimated_delivery' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['code'] = strtoupper(trim($data['code']));
        return $data;
    }
}
