<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array { return [new Middleware('permission:users.manage')]; }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = User::query()->with('roles')->select('users.*');
            return DataTables::eloquent($q)
                ->addColumn('roles_list', fn ($u) => $u->roles->pluck('name')->join(', '))
                ->editColumn('created_at', fn ($u) => $u->created_at?->format('Y-m-d'))
                ->addColumn('actions', function ($u) {
                    $e = route('admin.users.edit', $u); $d = route('admin.users.destroy', $u);
                    $html = '<a href="' . e($e) . '" class="btn btn-sm btn-outline-primary rounded-0 me-1">Edit</a>';
                    if (auth()->id() !== $u->id) {
                        $html .= '<button type="button" class="btn btn-sm btn-outline-danger rounded-0 js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this user?" data-reload-table="1">Delete</button>';
                    }
                    return $html;
                })->rawColumns(['actions'])->toJson();
        }
        return view('admin.users.index');
    }

    public function create() { return view('admin.users.form', ['user' => new User(), 'roles' => Role::orderBy('name')->get(), 'selectedRoles' => []]); }

    public function store(UserRequest $request)
    {
        $d = $request->validated();
        $user = User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'is_admin'=>(bool)($d['is_admin'] ?? false)]);
        $user->syncRoles($d['roles'] ?? []);
        activity()->causedBy($request->user())->performedOn($user)->log('Admin user created');
        if ($request->expectsJson()) return response()->json(['message'=>'User created.','redirect'=>route('admin.users.index')]);
        return redirect()->route('admin.users.index')->with('success','User created.');
    }

    public function edit(User $user) { return view('admin.users.form', ['user'=>$user,'roles'=>Role::orderBy('name')->get(),'selectedRoles'=>$user->roles->pluck('name')->toArray()]); }

    public function update(UserRequest $request, User $user)
    {
        $d = $request->validated();
        $payload = ['name'=>$d['name'],'email'=>$d['email'],'is_admin'=>(bool)($d['is_admin'] ?? false)];
        if (! empty($d['password'])) $payload['password'] = Hash::make($d['password']);
        $user->update($payload); $user->syncRoles($d['roles'] ?? []);
        activity()->causedBy($request->user())->performedOn($user)->log('Admin user updated');
        if ($request->expectsJson()) return response()->json(['message'=>'User updated.']);
        return redirect()->route('admin.users.index')->with('success','User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if (auth()->id() === $user->id) {
            if ($request->expectsJson()) return response()->json(['message' => 'You cannot delete yourself.'], 422);
            return back()->with('error', 'You cannot delete yourself.');
        }
        $user->delete();
        if ($request->expectsJson()) return response()->json(['message'=>'User deleted.']);
        return redirect()->route('admin.users.index')->with('success','User deleted.');
    }
}
