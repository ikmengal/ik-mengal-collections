<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:products.view', only: ['index', 'show']),
            new Middleware('permission:products.create', only: ['create', 'store']),
            new Middleware('permission:products.edit', only: ['edit', 'update', 'uploadImages', 'destroyImage', 'makePrimaryImage']),
            new Middleware('permission:products.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Product::query()->with('category')->select('products.*');
            return DataTables::eloquent($q)
                ->addColumn('category_name', fn ($p) => $p->category?->name ?? '-')
                ->editColumn('price', fn ($p) => 'PKR ' . number_format((float) $p->price))
                ->editColumn('is_active', fn ($p) => $p->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->addColumn('actions', function ($p) {
                    $show = route('admin.products.show', $p);
                    $edit = route('admin.products.edit', $p);
                    $del = route('admin.products.destroy', $p);
                    $html = '<div class="d-flex gap-1 flex-wrap">';
                    if (auth()->user()?->can('products.view')) {
                        $html .= '<a href="' . e($show) . '" class="btn btn-sm btn-outline-secondary rounded-0">View</a>';
                    }
                    if (auth()->user()?->can('products.edit')) {
                        $html .= '<a href="' . e($edit) . '" class="btn btn-sm btn-outline-primary rounded-0">Edit</a>';
                    }
                    if (auth()->user()?->can('products.delete')) {
                        $html .= '<button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this product?" data-reload-table="1">Delete</button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['is_active', 'actions'])->toJson();
        }

         $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'featured' => Product::where('is_featured', true)->count(),
        ];

        return view('admin.products.index', compact('stats'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(ProductRequest $request)
    {
        $product = DB::transaction(function () use ($request) {
            $product = Product::create($this->productData($request));
            $this->syncImages($request, $product);
            $this->syncVariations($request, $product);
            return $product;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product created.',
                'redirect' => route('admin.products.edit', $product),
                'product_id' => $product->id,
            ]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images', 'variations']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'variations', 'category']);
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        DB::transaction(function () use ($request, $product) {
            $product->update($this->productData($request, $product->id));
            $this->syncImages($request, $product);
            $this->syncVariations($request, $product);
        });

        $product->refresh()->load(['images', 'variations', 'category']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Product updated.',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'is_active' => $product->is_active,
                    'images_count' => $product->images->count(),
                ],
            ]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product updated.');
    }

    public function destroy(Request $request, Product $product)
    {
        DB::transaction(function () use ($product) {
            $product->loadMissing('images');
            foreach ($product->images as $img) {
                $this->images->delete($img->image_path);
            }
            $product->delete();
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Product deleted.']);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function uploadImages(Request $request, Product $product)
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $uploaded = DB::transaction(function () use ($request, $product) {
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            $sort = (int) ($product->images()->max('sort_order') ?? 0);
            $created = [];
            foreach ($request->file('images', []) as $file) {
                if (! $file || ! $file->isValid()) continue;
                $sort++;
                $path = $this->images->store($file, 'products');
                $img = $product->images()->create([
                    'image_path' => $path,
                    'alt_text' => $product->name,
                    'is_primary' => ! $hasPrimary,
                    'sort_order' => $sort,
                ]);
                $created[] = [
                    'id' => $img->id,
                    'url' => $img->image_path,
                    'is_primary' => (bool) $img->is_primary,
                    'delete_url' => route('admin.products.images.destroy', $img),
                    'primary_url' => route('admin.products.images.primary', $img),
                ];
                if (! $hasPrimary) $hasPrimary = true;
            }
            return $created;
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Images uploaded.', 'images' => $uploaded]);
        }

        return back()->with('success', 'Images uploaded.');
    }
    public function destroyImage(Request $request, ProductImage $image)
    {
        $payload = DB::transaction(function () use ($image) {
            $productId = $image->product_id;
            $wasPrimary = $image->is_primary;
            $imageId = $image->id;
            $this->images->delete($image->image_path);
            $image->delete();
            $newPrimaryId = null;
            if ($wasPrimary) {
                $next = ProductImage::where('product_id', $productId)->orderBy('sort_order')->orderBy('id')->first();
                if ($next) {
                    $next->update(['is_primary' => true]);
                    $newPrimaryId = $next->id;
                }
            }
            return ['deleted_id' => $imageId, 'new_primary_id' => $newPrimaryId];
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Image deleted.'] + $payload);
        }

        return back()->with('success', 'Image deleted.');
    }

    public function makePrimaryImage(Request $request, ProductImage $image)
    {
        DB::transaction(function () use ($image) {
            ProductImage::where('product_id', $image->product_id)->where('id', '!=', $image->id)->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Primary image updated.', 'primary_id' => $image->id, 'product_id' => $image->product_id]);
        }

        return back()->with('success', 'Primary image updated.');
    }

    private function productData(ProductRequest $request, ?int $ignoreId = null): array
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_new'] = $request->boolean('is_new');
        $data['is_active'] = $request->boolean('is_active');
        $data['stock'] = (int) ($data['stock'] ?? 0);
        unset($data['images'], $data['variations']);
        return $data;
    }

    private function syncImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $sort = (int) ($product->images()->max('sort_order') ?? 0);

        foreach ($request->file('images') as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $sort++;
            $path = $this->images->store($file, 'products');
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $sort,
            ]);
            if (! $hasPrimary) {
                $hasPrimary = true;
            }
        }
    }

    private function syncVariations(Request $request, Product $product): void
    {
        $rows = $request->input('variations', []);
        foreach ($rows as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $id = isset($row['id']) && $row['id'] !== '' ? (int) $row['id'] : null;
            $delete = (bool) ($row['_delete'] ?? false);

            if ($id && $delete) {
                ProductVariation::where('product_id', $product->id)->where('id', $id)->delete();
                continue;
            }
            if ($name === '') {
                continue;
            }

            $payload = [
                'name' => $name,
                'sku' => $row['sku'] ?? null,
                'price' => ($row['price'] ?? '') !== '' ? $row['price'] : null,
                'stock' => (int) ($row['stock'] ?? 0),
                'is_active' => (bool) ($row['is_active'] ?? false),
                'sort_order' => (int) ($row['sort_order'] ?? 0),
            ];

            if ($id) {
                $v = ProductVariation::where('product_id', $product->id)->where('id', $id)->first();
                if ($v) {
                    $v->update($payload);
                    continue;
                }
            }

            $product->variations()->create($payload);
        }
    }
}
