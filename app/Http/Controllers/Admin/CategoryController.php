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
            $query = Category::query()->select('categories.*');
            return DataTables::eloquent($query)
                ->editColumn('is_active', fn ($c) => $c->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->editColumn('is_featured', fn ($c) => $c->is_featured ? 'Yes' : 'No')
                ->addColumn('actions', function ($c) {
                    $edit = route('admin.categories.edit', $c);
                    $del = route('admin.categories.destroy', $c);
                    $html = '<a href="' . e($edit) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a>';
                    if (auth()->user()?->can('categories.delete')) {
                        $html .= '<button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this category?" data-reload-table="1">Delete</button>';
                    }
                    return $html;
                })
                ->rawColumns(['is_active', 'actions'])
                ->toJson();
        }

        return view('admin.categories.index');
    }

    public function create() { return view('admin.categories.form', ['category' => new Category()]); }

    public function store(CategoryRequest $request)
    {
        $category = DB::transaction(function () use ($request) {
            $data = $this->prepare($request);
            if ($request->hasFile('image')) {
                $data['image'] = $this->images->store($request->file('image'), 'categories');
            }
            return Category::create($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Category created.', 'redirect' => route('admin.categories.edit', $category)]);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category) { return view('admin.categories.form', compact('category')); }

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
        if ($request->expectsJson()) return response()->json(['message' => 'Category updated.']);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Request $request, Category $category)
    {
        DB::transaction(function () use ($category) {
            $this->images->delete($category->image);
            $category->delete();
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Category deleted.']);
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
