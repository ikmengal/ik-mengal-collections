<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('inventory.view');

        $threshold = (int) $request->get('threshold', 5);
        if ($threshold < 0) $threshold = 0;

        if ($request->ajax()) {
            $query = Product::query()->with('category:id,name')->select('products.*');

            // low stock filter
            $query->where('stock', '<=', $threshold);

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->integer('category_id'));
            }

            if ($request->filled('stock_status')) {
                $status = $request->string('stock_status')->toString();
                if ($status === 'out') $query->where('stock', '<=', 0);
                elseif ($status === 'low') $query->where('stock', '>', 0)->where('stock', '<=', $threshold);
            }

            return DataTables::eloquent($query)
                ->addColumn('category_name', fn ($p) => e($p->category?->name ?? '-'))
                ->addColumn('stock_badge', function ($p) use ($threshold) {
                    if ((int)$p->stock <= 0) return '<span class="badge bg-label-danger">Out of Stock</span>';
                    if ((int)$p->stock <= $threshold) return '<span class="badge bg-label-warning">Low Stock</span>';
                    return '<span class="badge bg-label-success">In Stock</span>';
                })
                ->editColumn('price', fn ($p) => 'PKR ' . number_format((float)$p->price, 2))
                ->editColumn('is_active', fn ($p) => $p->is_active ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-secondary">Inactive</span>')
                ->addColumn('actions', function ($p) {
                    $url = route('admin.products.edit', $p);
                    return '<a href="' . e($url) . '" class="btn btn-sm btn-label-primary"><i class="ti ti-edit me-1"></i>Edit Product</a>';
                })
                ->rawColumns(['stock_badge', 'is_active', 'actions'])
                ->toJson();
        }

        $categories = Category::orderBy('name')->get(['id','name']);
        return view('admin.inventory.index', compact('categories', 'threshold'));
    }
}
