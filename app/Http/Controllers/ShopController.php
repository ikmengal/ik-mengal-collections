<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->withApprovedReviewStats()->with(['category', 'primaryImage', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        $searchQuery = trim((string) $request->q);
        if ($searchQuery !== '') {
            $q = $searchQuery;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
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

        return view('pages.shop', compact('products', 'categories', 'activeCategory', 'sort', 'searchQuery'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);
        $products = Product::active()->withApprovedReviewStats()->where('category_id', $category->id)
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
        $related = Product::active()->withApprovedReviewStats()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage', 'images'])
            ->take(4)->get();
        $reviews = \App\Models\Review::where('product_id', $product->id)
            ->where('is_approved', true)
            ->latest()
            ->get();
        $averageRating = $reviews->count() ? round($reviews->avg('rating'), 1) : 0;

        return view('pages.product', compact('product', 'related', 'reviews', 'averageRating'));
    }

    public function storeReview(\Illuminate\Http\Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $review = \App\Models\Review::create([
            ...$data,
            'product_id' => $product->id,
            'is_approved' => false,
        ]);

        $review->load('product:id,name');
        $admins = \App\Models\User::query()->where('is_admin', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\NewReviewSubmitted($review));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your review has been submitted and will appear after approval.',
            ]);
        }

        return back()->with('success', 'Thank you! Your review has been submitted and will appear after approval.');
    }
}
