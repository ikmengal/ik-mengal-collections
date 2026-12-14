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

    public static function middleware(): array {
        return [new Middleware('permission:settings.manage')];
    }

    public function index(Request $request)
    {
        if ($request->ajax() && !$request->boolean('modal')) {
            $q = Banner::query()->select('banners.*')->latest('id');
            return DataTables::eloquent($q)
                ->editColumn('is_active',
                    fn ($b) => $b->is_active ?
                    '<span class="badge bg-label-success">Active</span>' :
                    '<span class="badge bg-label-secondary">Inactive</span>'
                )
                ->editColumn('image',
                    fn ($b) => $b->image ?
                    '<img src="' . e($b->image) . '" style="height:42px;width:76px;object-fit:cover;border-radius:6px">' :
                    '<span class="text-muted">—</span>'
                )
                ->editColumn('placement',
                    fn ($b) =>
                    '<span class="badge bg-label-primary">' . e(ucwords(str_replace('_',' ', $b->placement))) . '</span>'
                )
                ->addColumn('actions', function ($b) {
                    $edit = route('admin.banners.edit', $b);
                    $del = route('admin.banners.destroy', $b);
                    return '<div class="d-inline-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-banner" data-url="' . e($edit) . '" title="Edit"><i class="ti ti-edit"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this banner?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>'
                        . '</div>';
                })
                ->rawColumns(['is_active', 'image', 'placement', 'actions'])
            ->toJson();
        }
        return view('admin.banners.index');
    }

    public function create() {
        return view('admin.banners.form', ['banner' => new Banner()]);
    }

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
        if ($request->expectsJson()) return response()->json(['message' => 'Banner created successfully.']);
        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Request $request, Banner $banner)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'banner' => $banner,
                'update_url' => route('admin.banners.update', $banner),
            ]);
        }
        return view('admin.banners.form', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        DB::transaction(function () use ($request, $banner) {
            $data = $request->validated();
            if ($request->hasFile('image')) {
                $this->images->delete($banner->image);
                $data['image'] = $this->images->store($request->file('image'), 'banners');
            }
            if ($request->hasFile('mobile_image')) {
                $this->images->delete($banner->mobile_image);
                $data['mobile_image'] = $this->images->store($request->file('mobile_image'), 'banners');
            }
            $data['is_active'] = $request->boolean('is_active');
            $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
            $banner->update($data);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Banner updated successfully.']);
        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Request $request, Banner $banner)
    {
        DB::transaction(function () use ($banner) {
            $this->images->delete($banner->image);
            $this->images->delete($banner->mobile_image);
            $banner->delete();
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Banner deleted successfully.']);
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }
}
