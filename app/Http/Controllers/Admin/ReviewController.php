<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('reviews.view');

        if ($request->ajax() && ! $request->boolean('stats')) {
            $query = Review::query()->with('product:id,name')->latest();

            if ($request->filled('status')) {
                $status = $request->string('status')->toString();
                if ($status === 'approved') $query->where('is_approved', true);
                if ($status === 'pending') $query->where('is_approved', false);
            }
            if ($request->filled('rating')) {
                $query->where('rating', (int) $request->rating);
            }
            if ($request->filled('product_id')) {
                $query->where('product_id', (int) $request->product_id);
            }
            if ($request->filled('search_term')) {
                $term = trim((string) $request->search_term);
                $query->where(function ($q) use ($term) {
                    $q->where('customer_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('title', 'like', "%{$term}%")
                        ->orWhere('comment', 'like', "%{$term}%");
                });
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('customer_name', function (Review $review) {
                    $email = $review->email ? '<div class="small text-muted">' . e($review->email) . '</div>' : '';
                    return '<div class="fw-semibold">' . e($review->customer_name) . '</div>' . $email;
                })
                ->addColumn('product_name', fn (Review $review) => e($review->product?->name ?? '-'))
                ->addColumn('rating_stars', function (Review $review) {
                    $r = max(1, min(5, (int) $review->rating));
                    return '<span class="text-warning">' . str_repeat('★', $r) . '</span><span class="text-muted">' . str_repeat('★', 5 - $r) . '</span>';
                })
                ->editColumn('comment', function (Review $review) {
                    $title = $review->title ? '<div class="fw-semibold">' . e($review->title) . '</div>' : '';
                    $comment = e(\Illuminate\Support\Str::limit((string) $review->comment, 80));
                    return $title . '<div class="small text-muted">' . $comment . '</div>';
                })
                ->addColumn('status_badge', function (Review $review) {
                    return $review->is_approved
                        ? '<span class="badge bg-label-success">Approved</span>'
                        : '<span class="badge bg-label-warning">Pending</span>';
                })
                ->editColumn('created_at', fn (Review $review) => $review->created_at?->format('d M Y'))
                ->addColumn('action', function (Review $review) {
                    $html = '<div class="d-flex gap-1 justify-content-end">';
                    $showUrl = route('admin.reviews.show', $review);
                    $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-view-review" data-url="' . e($showUrl) . '" title="View"><i class="ti ti-eye"></i></button>';

                    if (auth()->user()?->can('reviews.edit')) {
                        $toggleUrl = route('admin.reviews.update', $review);
                        $label = $review->is_approved ? 'Unapprove' : 'Approve';
                        $icon = $review->is_approved ? 'ti-x' : 'ti-check';
                        $btnClass = $review->is_approved ? 'btn-label-warning' : 'btn-label-success';
                        $html .= '<button type="button" class="btn btn-sm btn-icon ' . $btnClass . ' js-toggle-review" data-url="' . e($toggleUrl) . '" data-approved="' . ($review->is_approved ? '1' : '0') . '" title="' . $label . '"><i class="ti ' . $icon . '"></i></button>';
                    }

                    if (auth()->user()?->can('testimonials.create') && $review->is_approved) {
                        $quote = trim((string) ($review->comment ?: $review->title ?: ''));
                        $alreadyAdded = $quote !== '' && \App\Models\Testimonial::where('name', $review->customer_name)
                            ->where('quote', $quote)
                            ->exists();
                        if (!$alreadyAdded) {
                            $mk = route('admin.reviews.make-testimonial', $review);
                            $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-info js-make-testimonial" data-url="' . e($mk) . '" title="Add to Testimonials"><i class="ti ti-quote"></i></button>';
                        } else {
                            $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-secondary" disabled title="Already added to Testimonials"><i class="ti ti-check"></i></button>';
                        }
                    }
                    if (auth()->user()?->can('reviews.delete')) {
                        $del = route('admin.reviews.destroy', $review);
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger delete" data-del-url="' . e($del) . '" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['customer_name', 'rating_stars', 'comment', 'status_badge', 'action'])
                ->make(true);
        }

        $products = Product::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.reviews.index', compact('products'));
    }

    public function show(Review $review)
    {
        $this->authorize('reviews.view');
        $review->load('product:id,name');

        return response()->json([
            'id' => $review->id,
            'customer_name' => $review->customer_name,
            'email' => $review->email,
            'product' => $review->product?->name,
            'rating' => $review->rating,
            'title' => $review->title,
            'comment' => $review->comment,
            'is_approved' => $review->is_approved,
            'created_at' => $review->created_at?->format('d M Y h:i A'),
        ]);
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('reviews.edit');
        $review->update(['is_approved' => ! $review->is_approved]);

        return response()->json([
            'message' => $review->is_approved ? 'Review approved.' : 'Review marked as pending.',
            'is_approved' => $review->is_approved,
        ]);
    }

    public function makeTestimonial(Review $review)
    {
        $this->authorize('reviews.edit');

        $quote = trim((string) ($review->comment ?: $review->title ?: ''));
        if ($quote === '') {
            return response()->json(['message' => 'This review has no comment/title to use as testimonial.'], 422);
        }

        $exists = \App\Models\Testimonial::where('name', $review->customer_name)
            ->where('quote', $quote)
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'This review is already added to testimonials.'], 422);
        }

        \App\Models\Testimonial::create([
            'name' => $review->customer_name,
            'location' => null,
            'quote' => $quote,
            'avatar' => null,
            'rating' => max(1, min(5, (int) $review->rating)),
            'is_active' => true,
            'sort_order' => ((int) \App\Models\Testimonial::max('sort_order')) + 1,
        ]);

        return response()->json(['message' => 'Review added to testimonials successfully.']);
    }

    public function destroy(Review $review)
    {
        $this->authorize('reviews.delete');
        $review->delete();

        return response()->json(['message' => 'Review deleted successfully.']);
    }
}
