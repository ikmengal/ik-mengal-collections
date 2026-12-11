<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class PermissionsController extends Controller implements HasMiddleware
{
    public static function middleware(): array { return [new Middleware('permission:permissions.manage')]; }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = Permission::query()->select('permissions.*')->orderBy('name');
            return DataTables::eloquent($q)
                ->addColumn('assigned_to', function ($p) {
                    $roles = $p->roles()->pluck('name')->take(3);
                    $html = '';
                    foreach ($roles as $role) {
                        $html .= '<span class="badge bg-label-primary me-1">' . e($role) . '</span>';
                    }
                    $count = $p->roles()->count();
                    if ($count > 3) $html .= '<span class="badge bg-label-secondary">+' . ($count - 3) . '</span>';
                    return $html ?: '<span class="text-muted">—</span>';
                })
                ->editColumn('created_at', fn($p) => $p->created_at?->format('d M Y'))
                ->addColumn('actions', function ($p) {
                    $e = route('admin.permissions.edit', $p); $d = route('admin.permissions.destroy', $p);
                    return '<div class="d-flex gap-1"><button type="button" class="btn btn-sm btn-icon btn-outline-primary js-edit-permission" data-url="' . e($e) . '" title="Edit"><i class="ti ti-edit"></i></button><button type="button" class="btn btn-sm btn-outline-danger js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this permission?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button></div>';
                })->rawColumns(['assigned_to','actions'])->toJson();
        }
        return view('admin.permissions.index');
    }

    public function create() { return view('admin.permissions.form', ['permission' => new Permission()]); }

    public function store(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:120','unique:permissions,name']]);
        $p=Permission::create(['name'=>$data['name'],'guard_name'=>'web']);
        activity()->causedBy($request->user())->performedOn($p)->log('Permission created');
        if($request->expectsJson()) return response()->json(['message'=>'Permission created.','permission'=>['id'=>$p->id,'name'=>$p->name]]);
        return redirect()->route('admin.permissions.index')->with('success','Permission created.');
    }

    public function edit(Request $request, Permission $permission)
    {
        if ($request->expectsJson()) {
            return response()->json(['permission' => ['id'=>$permission->id,'name'=>$permission->name,'update_url'=>route('admin.permissions.update',$permission)]]);
        }
        return view('admin.permissions.form', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $data=$request->validate(['name'=>['required','string','max:120','unique:permissions,name,'.$permission->id]]);
        $permission->update(['name'=>$data['name']]);
        activity()->causedBy($request->user())->performedOn($permission)->log('Permission updated');
        if($request->expectsJson()) return response()->json(['message'=>'Permission updated.','permission'=>['id'=>$permission->id,'name'=>$permission->name]]);
        return redirect()->route('admin.permissions.index')->with('success','Permission updated.');
    }

    public function destroy(Request $request, Permission $permission)
    {
        $permission->delete();
        if($request->expectsJson()) return response()->json(['message'=>'Permission deleted.']);
        return redirect()->route('admin.permissions.index')->with('success','Permission deleted.');
    }
}
