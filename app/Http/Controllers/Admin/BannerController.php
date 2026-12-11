<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array { return [new Middleware('permission:settings.manage')]; }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Banner::query()->select('banners.*');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($b) => $b->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->editColumn('image', fn ($b) => $b->image ? '<img src="' . e($b->image) . '" style="height:40px;width:70px;object-fit:cover">' : '')
                ->addColumn('actions', function ($b) {
                    $edit = route('admin.banners.edit', $b);
                    $del = route('admin.banners.destroy', $b);
                    return '<a href="' . e($edit) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this banner?" data-reload-table="1">Delete</button>';
                })
                ->rawColumns(['is_active', 'image', 'actions'])
                ->toJson();
        }
        return view('admin.banners.index');
    }

    public function create() { return view('admin.banners.form', ['banner' => new Banner()]); }

    public function store(BannerRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['image'] = $this->images->store($request->file('image'), 'banners');
            if ($request->hasFile('mobile_image')) $data['mobile_image'] = $this->images->store($request->file('mobile_image'), 'banners');
            $data['is_active'] = $request->boolean('is_active');
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
            Banner::create($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Banner created.', 'redirect' => route('admin.banners.index')]);
        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner) { return view('admin.banners.form', compact('banner')); }

    public function update(BannerRequest $request, Banner $banner)
    {
        DB::transaction(function () use ($request, $banner) {
            $data = $request->validated();
            if ($request->hasFile('image')) { $this->images->delete($banner->image); $data['image'] = $this->images->store($request->file('image'), 'banners'); }
            if ($request->hasFile('mobile_image')) { $this->images->delete($banner->mobile_image); $data['mobile_image'] = $this->images->store($request->file('mobile_image'), 'banners'); }
            $data['is_active'] = $request->boolean('is_active');
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
            $banner->update($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Banner updated.']);
        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Request $request, Banner $banner)
    {
        DB::transaction(function () use ($banner) {
            $this->images->delete($banner->image);
            $this->images->delete($banner->mobile_image);
            $banner->delete();
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Banner deleted.']);
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }
}
