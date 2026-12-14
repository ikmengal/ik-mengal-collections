<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:categories.view', only: ['index']),
            new Middleware('permission:categories.create', only: ['create', 'store']),
            new Middleware('permission:categories.edit', only: ['edit', 'update']),
            new Middleware('permission:categories.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Category::query()->select('categories.*')->latest('id');
            return DataTables::eloquent($query)
                ->addColumn('image_preview', fn ($c) => $c->image
                    ? '<img src="' . e($c->image) . '" alt="" style="height:40px;width:56px;object-fit:cover;border-radius:6px;">'
                    : '<span class="badge bg-label-secondary">No Image</span>')
                ->editColumn('is_active', fn ($c) => $c->is_active
                    ? '<span class="badge bg-label-success">Active</span>'
                    : '<span class="badge bg-label-secondary">Inactive</span>')
                ->editColumn('is_featured', fn ($c) => $c->is_featured
                    ? '<span class="badge bg-label-warning">Featured</span>'
                    : '<span class="text-muted">—</span>')
                ->addColumn('actions', function ($c) {
                    $edit = route('admin.categories.edit', $c);
                    $del = route('admin.categories.destroy', $c);
                    $html = '<div class="d-inline-flex gap-1">';
                    if (auth()->user()?->can('categories.edit')) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-category" data-url="' . e($edit) . '" title="Edit"><i class="ti ti-edit"></i></button>';
                    }
                    if (auth()->user()?->can('categories.delete')) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this category?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['image_preview', 'is_active', 'is_featured', 'actions'])
                ->toJson();
        }
        return view('admin.categories.index');
    }

    public function create() {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $this->prepare($request);
            if ($request->hasFile('image')) {
                $data['image'] = $this->images->store($request->file('image'), 'categories');
            }
            Category::create($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Category created successfully.']);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Request $request, Category $category)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'category' => $category,
                'update_url' => route('admin.categories.update', $category),
            ]);
        }
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        DB::transaction(function () use ($request, $category) {
            $data = $this->prepare($request, $category->id);
            if ($request->hasFile('image')) {
                $this->images->delete($category->image);
                $data['image'] = $this->images->store($request->file('image'), 'categories');
            }
            $category->update($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Category updated successfully.']);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Request $request, Category $category)
    {
        DB::transaction(function () use ($category) {
            $this->images->delete($category->image);
            $category->delete();
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Category deleted successfully.']);
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    private function prepare(CategoryRequest $request, ?int $ignoreId = null): array
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['image']);
        return $data;
    }
}
