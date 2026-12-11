<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:faqs.view', only: ['index']),
            new Middleware('permission:faqs.create', only: ['create', 'store']),
            new Middleware('permission:faqs.edit', only: ['edit', 'update']),
            new Middleware('permission:faqs.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Faq::query()->select('faqs.*');
            return DataTables::eloquent($q)
                ->editColumn('is_active', fn ($f) => $f->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>')
                ->addColumn('actions', function ($f) {
                    $e = route('admin.faqs.edit', $f); $d = route('admin.faqs.destroy', $f);
                    return '<a href="' . e($e) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a><button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this FAQ?" data-reload-table="1">Delete</button>';
                })->rawColumns(['is_active', 'actions'])->toJson();
        }
        return view('admin.faqs.index');
    }

    public function create() { return view('admin.faqs.form', ['faq' => new Faq()]); }
    public function store(FaqRequest $request) { $d=$request->validated(); $d['is_active']=$request->boolean('is_active'); $d['sort_order']=(int)($d['sort_order']??0); Faq::create($d); if($request->expectsJson()) return response()->json(['message'=>'FAQ created.','redirect'=>route('admin.faqs.index')]); return redirect()->route('admin.faqs.index')->with('success','FAQ created.'); }
    public function edit(Faq $faq) { return view('admin.faqs.form', compact('faq')); }
    public function update(FaqRequest $request, Faq $faq) { $d=$request->validated(); $d['is_active']=$request->boolean('is_active'); $d['sort_order']=(int)($d['sort_order']??0); $faq->update($d); if($request->expectsJson()) return response()->json(['message'=>'FAQ updated.']); return redirect()->route('admin.faqs.index')->with('success','FAQ updated.'); }
    public function destroy(Request $request, Faq $faq) { $faq->delete(); if($request->expectsJson()) return response()->json(['message'=>'FAQ deleted.']); return redirect()->route('admin.faqs.index')->with('success','FAQ deleted.'); }
}
