<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['category', 'primaryImage', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $sort = $request->string('sort', 'latest');
        $query = match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->get();
        $activeCategory = $request->filled('category') ? Category::where('slug', $request->string('category'))->first() : null;

        return view('pages.shop', compact('products', 'categories', 'activeCategory', 'sort'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);
        $products = Product::active()->where('category_id', $category->id)
            ->with(['category', 'primaryImage', 'images'])
            ->latest()->paginate(12);
        $categories = Category::active()->orderBy('sort_order')->get();
        $activeCategory = $category;

        return view('pages.shop', compact('products', 'categories', 'activeCategory'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['category', 'images']);
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage', 'images'])
            ->take(4)->get();

        return view('pages.product', compact('product', 'related'));
    }
}
