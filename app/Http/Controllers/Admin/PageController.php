<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PageController extends Controller implements HasMiddleware
{
    public function __construct(private ImageService $images) {}

    public static function middleware(): array { return [new Middleware('permission:settings.manage')]; }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Page::query()->select('pages.*')->latest('id');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($p) => $p->is_active ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-secondary">Inactive</span>')
                ->editColumn('slug', fn ($p) => '<code>' . e($p->slug) . '</code>')
                ->addColumn('actions', function ($p) {
                    $edit = route('admin.pages.edit', $p);
                    $del = route('admin.pages.destroy', $p);
                    return '<div class="d-inline-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-page" data-url="' . e($edit) . '" title="Edit"><i class="ti ti-edit"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($del) . '" data-method="DELETE" data-confirm="Delete this page?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>'
                        . '</div>';
                })->rawColumns(['is_active', 'slug', 'actions'])->toJson();
        }
        return view('admin.pages.index');
    }

    public function create() { return view('admin.pages.form', ['page' => new Page()]); }

    public function store(PageRequest $request)
    {
        DB::transaction(function () use ($request) {
            $d = $request->validated();
            $d['slug'] = Str::slug($d['slug'] ?: $d['title']);
            $d['is_active'] = $request->boolean('is_active');
            if ($request->hasFile('hero_image')) $d['hero_image'] = $this->images->store($request->file('hero_image'), 'pages');
            Page::create($d);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Page created successfully.']);
        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Request $request, Page $page)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'page' => $page,
                'update_url' => route('admin.pages.update', $page),
            ]);
        }
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page)
    {
        DB::transaction(function () use ($request, $page) {
            $d = $request->validated();
            $d['slug'] = Str::slug($d['slug'] ?: $d['title']);
            $d['is_active'] = $request->boolean('is_active');
            if ($request->hasFile('hero_image')) {
                $this->images->delete($page->hero_image);
                $d['hero_image'] = $this->images->store($request->file('hero_image'), 'pages');
            }
            $page->update($d);
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Page updated successfully.']);
        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Request $request, Page $page)
    {
        DB::transaction(function () use ($page) {
            $this->images->delete($page->hero_image);
            $page->delete();
        });
        if ($request->expectsJson()) return response()->json(['message' => 'Page deleted successfully.']);
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
