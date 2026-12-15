<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array { return [new Middleware('permission:roles.manage')]; }

    public function index(Request $request)
    {
        if ($request->ajax() && $request->boolean('cards')) {
            $roles = Role::query()
                ->withCount('users')
                ->with([
                    'permissions:id,name',
                    'users:id,name',
                ])
                ->orderBy('name')
                ->get();

            return response()->json([
                'roles' => $roles->map(function ($r) {
                    $users = $r->users->take(5)->map(fn ($u) => [
                        'name' => $u->name,
                        'initials' => collect(preg_split('/\s+/', trim((string) $u->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                            ->implode(''),
                    ])->values();

                    return [
                        'id' => $r->id,
                        'name' => $r->name,
                        'users_count' => $r->users_count,
                        'users' => $users,
                        'permissions_count' => $r->permissions->count(),
                        'permissions' => $r->permissions->pluck('name')->values(),
                        'edit_url' => route('admin.roles.edit', $r),
                        'update_url' => route('admin.roles.update', $r),
                        'delete_url' => route('admin.roles.destroy', $r),
                        'is_super' => $r->name === 'Super Admin',
                    ];
                })->values(),
            ]);
        }

        if ($request->ajax()) {
            $q = Role::query()->withCount('permissions')->select('roles.*');
            return DataTables::eloquent($q)->addColumn('actions', function ($r) {
                $e = route('admin.roles.edit', $r); $d = route('admin.roles.destroy', $r);
                $html = '<a href="' . e($e) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a>';
                if ($r->name !== 'Super Admin') {
                    $html .= '<button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this role?" data-reload-table="1">Delete</button>';
                }
                return $html;
            })->rawColumns(['actions'])->toJson();
        }

        $permissions = Permission::orderBy('name')->get(['id','name']);
        return view('admin.roles.index', compact('permissions'));
    }

    public function create() { return view('admin.roles.form', ['role' => new Role(), 'permissions' => Permission::orderBy('name')->get(), 'selected' => []]); }

    public function store(RoleRequest $request)
    {
        $role = Role::create(['name'=>$request->validated('name'),'guard_name'=>'web']);
        $role->syncPermissions($request->validated('permissions') ?? []);
        activity()->causedBy($request->user())->performedOn($role)->log('Role created');
        if($request->expectsJson()) return response()->json(['message'=>'Role created.','role'=>['id'=>$role->id,'name'=>$role->name]]);
        return redirect()->route('admin.roles.index')->with('success','Role created.');
    }

    public function edit(Request $request, Role $role)
    {
        $role->load('permissions:id,name');
        if ($request->expectsJson()) {
            return response()->json([
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'permissions' => $role->permissions->pluck('name')->values(),
                    'update_url' => route('admin.roles.update', $role),
                ],
            ]);
        }
        return view('admin.roles.form', ['role'=>$role,'permissions'=>Permission::orderBy('name')->get(),'selected'=>$role->permissions->pluck('name')->toArray()]);
    }

    public function update(RoleRequest $request, Role $role)
    {
        $role->update(['name'=>$request->validated('name')]);
        $role->syncPermissions($request->validated('permissions') ?? []);
        activity()->causedBy($request->user())->performedOn($role)->log('Role updated');
        if($request->expectsJson()) return response()->json(['message'=>'Role updated.','role'=>['id'=>$role->id,'name'=>$role->name]]);
        return redirect()->route('admin.roles.index')->with('success','Role updated.');
    }

    public function destroy(Request $request, Role $role)
    {
        if ($role->name === 'Super Admin') {
            if($request->expectsJson()) return response()->json(['message'=>'Super Admin role cannot be deleted.'],422);
            return back()->with('error','Super Admin role cannot be deleted.');
        }
        $role->delete();
        if($request->expectsJson()) return response()->json(['message'=>'Role deleted.']);
        return redirect()->route('admin.roles.index')->with('success','Role deleted.');
    }
}
