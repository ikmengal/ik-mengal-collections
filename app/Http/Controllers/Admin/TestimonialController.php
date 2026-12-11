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
            $q = Testimonial::query()->select('testimonials.*');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($t) => $t->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->addColumn('actions', function ($t) {
                    $e = route('admin.testimonials.edit', $t); $d = route('admin.testimonials.destroy', $t);
                    return '<a href="' . e($e) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a><button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this testimonial?" data-reload-table="1">Delete</button>';
                })->rawColumns(['is_active', 'actions'])->toJson();
        }
        return view('admin.testimonials.index');
    }

    public function create() { return view('admin.testimonials.form', ['testimonial' => new Testimonial()]); }
    public function store(TestimonialRequest $request) { DB::transaction(function() use($request){ $d=$request->validated(); $d['is_active']=$request->boolean('is_active'); $d['sort_order']=(int)($d['sort_order']??0); $d['rating']=(int)($d['rating']??5); if($request->hasFile('avatar')) $d['avatar']=$this->images->store($request->file('avatar'),'testimonials'); Testimonial::create($d); }); if($request->expectsJson()) return response()->json(['message'=>'Testimonial created.','redirect'=>route('admin.testimonials.index')]); return redirect()->route('admin.testimonials.index')->with('success','Testimonial created.'); }
    public function edit(Testimonial $testimonial) { return view('admin.testimonials.form', compact('testimonial')); }
    public function update(TestimonialRequest $request, Testimonial $testimonial) { DB::transaction(function() use($request,$testimonial){ $d=$request->validated(); $d['is_active']=$request->boolean('is_active'); $d['sort_order']=(int)($d['sort_order']??0); $d['rating']=(int)($d['rating']??5); if($request->hasFile('avatar')) { $this->images->delete($testimonial->avatar); $d['avatar']=$this->images->store($request->file('avatar'),'testimonials'); } $testimonial->update($d); }); if($request->expectsJson()) return response()->json(['message'=>'Testimonial updated.']); return redirect()->route('admin.testimonials.index')->with('success','Testimonial updated.'); }
    public function destroy(Request $request, Testimonial $testimonial) { DB::transaction(function() use($testimonial){ $this->images->delete($testimonial->avatar); $testimonial->delete(); }); if($request->expectsJson()) return response()->json(['message'=>'Testimonial deleted.']); return redirect()->route('admin.testimonials.index')->with('success','Testimonial deleted.'); }
}
