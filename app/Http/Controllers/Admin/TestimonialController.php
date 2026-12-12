<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:testimonials.view', only: ['index']),
            new Middleware('permission:testimonials.create', only: ['create', 'store']),
            new Middleware('permission:testimonials.edit', only: ['edit', 'update']),
            new Middleware('permission:testimonials.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Testimonial::query()->select('testimonials.*')->latest('id');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($t) => $t->is_active ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-secondary">Inactive</span>')
                ->editColumn('rating', fn ($t) => '<span class="text-warning">' . str_repeat('★', max(0, (int)$t->rating)) . '</span><span class="text-muted small ms-1">' . (int)$t->rating . '/5</span>')
                ->addColumn('actions', function ($t) {
                    $e = route('admin.testimonials.edit', $t); $d = route('admin.testimonials.destroy', $t);
                    return '<div class="d-inline-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-testimonial" data-url="' . e($e) . '" title="Edit"><i class="ti ti-edit"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this testimonial?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>'
                        . '</div>';
                })->rawColumns(['is_active', 'rating', 'actions'])->toJson();
        }
        return view('admin.testimonials.index');
    }

    public function create() { return view('admin.testimonials.form', ['testimonial' => new Testimonial()]); }

    public function store(TestimonialRequest $request)
    {
        DB::transaction(function () use ($request) {
            $d = $request->validated();
            $d['is_active'] = $request->boolean('is_active');
            $d['sort_order'] = (int)($d['sort_order'] ?? 0);
            $d['rating'] = (int)($d['rating'] ?? 5);
            if ($request->hasFile('avatar')) $d['avatar'] = $this->images->store($request->file('avatar'), 'testimonials');
            Testimonial::create($d);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Testimonial created successfully.']);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created.');
    }

    public function edit(Request $request, Testimonial $testimonial)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['testimonial' => $testimonial, 'update_url' => route('admin.testimonials.update', $testimonial)]);
        }
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial)
    {
        DB::transaction(function () use ($request, $testimonial) {
            $d = $request->validated();
            $d['is_active'] = $request->boolean('is_active');
            $d['sort_order'] = (int)($d['sort_order'] ?? 0);
            $d['rating'] = (int)($d['rating'] ?? 5);
            if ($request->hasFile('avatar')) { $this->images->delete($testimonial->avatar); $d['avatar'] = $this->images->store($request->file('avatar'), 'testimonials'); }
            $testimonial->update($d);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Testimonial updated successfully.']);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Request $request, Testimonial $testimonial)
    {
        DB::transaction(function () use ($testimonial) { $this->images->delete($testimonial->avatar); $testimonial->delete(); });
        if ($request->expectsJson()) return response()->json(['message' => 'Testimonial deleted successfully.']);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }
}
