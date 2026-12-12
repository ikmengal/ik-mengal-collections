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
            $q = User::query()->with('roles')->select('users.*')->latest('id');
            return DataTables::eloquent($q)
                ->addColumn('roles_list', function ($u) {
                    $roles = $u->roles->pluck('name');
                    if ($roles->isEmpty()) return '<span class="text-muted">—</span>';
                    return $roles->map(fn($r) => '<span class="badge bg-label-primary me-1">' . e($r) . '</span>')->join('');
                })
                ->editColumn('is_admin', fn ($u) => $u->is_admin ? '<span class="badge bg-label-success">Yes</span>' : '<span class="badge bg-label-secondary">No</span>')
                ->editColumn('created_at', fn ($u) => $u->created_at?->format('d M Y'))
                ->addColumn('actions', function ($u) {
                    $e = route('admin.users.edit', $u); $d = route('admin.users.destroy', $u);
                    $html = '<div class="d-inline-flex gap-1">';
                    $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-primary js-edit-user" data-url="' . e($e) . '" title="Edit"><i class="ti ti-edit"></i></button>';
                    if (auth()->id() !== $u->id) {
                        $html .= '<button type="button" class="btn btn-sm btn-icon btn-label-danger js-ajax-action" data-url="' . e($d) . '" data-method="DELETE" data-confirm="Delete this user?" data-reload-table="1" title="Delete"><i class="ti ti-trash"></i></button>';
                    }
                    $html .= '</div>';
                    return $html;
                })->rawColumns(['roles_list', 'is_admin', 'actions'])->toJson();
        }
        $roles = Role::orderBy('name')->get(['id','name']);
        return view('admin.users.index', compact('roles'));
    }

    public function create() { return view('admin.users.form', ['user' => new User(), 'roles' => Role::orderBy('name')->get(), 'selectedRoles' => []]); }

    public function store(UserRequest $request)
    {
        $d = $request->validated();
        $user = User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'password' => Hash::make($d['password']),
            'is_admin' => (bool)($d['is_admin'] ?? false),
        ]);
        $roles = $d['roles'] ?? [];
        if ($user->is_admin && !in_array('Super Admin', $roles, true)) {
            $roles[] = 'Super Admin';
        }
        $user->syncRoles($roles);
        activity()->causedBy($request->user())->performedOn($user)->log('Admin user created');
        if ($request->expectsJson()) return response()->json(['message' => 'User created successfully.']);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(Request $request, User $user)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_admin' => (bool)$user->is_admin,
                    'roles' => $user->roles->pluck('name')->values(),
                ],
                'update_url' => route('admin.users.update', $user),
            ]);
        }
        return view('admin.users.form', ['user'=>$user,'roles'=>Role::orderBy('name')->get(),'selectedRoles'=>$user->roles->pluck('name')->toArray()]);
    }

    public function update(UserRequest $request, User $user)
    {
        $d = $request->validated();
        $payload = [
            'name' => $d['name'],
            'email' => $d['email'],
            'is_admin' => (bool)($d['is_admin'] ?? false),
        ];
        if (!empty($d['password'])) $payload['password'] = Hash::make($d['password']);
        $user->update($payload);
        $roles = $d['roles'] ?? [];
        if ($user->is_admin && !in_array('Super Admin', $roles, true)) {
            $roles[] = 'Super Admin';
        }
        $user->syncRoles($roles);
        activity()->causedBy($request->user())->performedOn($user)->log('Admin user updated');
        if ($request->expectsJson()) return response()->json(['message' => 'User updated successfully.']);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if (auth()->id() === $user->id) {
            if ($request->expectsJson()) return response()->json(['message' => 'You cannot delete yourself.'], 422);
            return back()->with('error', 'You cannot delete yourself.');
        }
        $user->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'User deleted successfully.']);
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
