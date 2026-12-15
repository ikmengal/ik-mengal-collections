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
    public static function middleware(): array
    {
        return [new Middleware('permission:permissions.manage')];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $permissions = Permission::query()->with('roles:id,name')->orderBy('name')->get();

            $groups = $permissions->groupBy(function ($p) {
                $parts = explode('.', (string) $p->name);
                return $parts[0] ?: 'general';
            });

            $rows = $groups->map(function ($items, $group) {
                $colors = [
                    'list' => 'bg-label-info',
                    'view' => 'bg-label-info',
                    'create' => 'bg-label-success',
                    'edit' => 'bg-label-warning',
                    'update' => 'bg-label-primary',
                    'delete' => 'bg-label-danger',
                    'status' => 'bg-label-secondary',
                    'manage' => 'bg-label-dark',
                ];

                $badges = $items->map(function ($p) use ($colors) {
                    $parts = explode('.', (string) $p->name);
                    $action = count($parts) > 1 ? implode('.', array_slice($parts, 1)) : $p->name;
                    $key = strtolower($parts[1] ?? $action);
                    $class = $colors[$key] ?? 'bg-label-primary';
                    $editUrl = route('admin.permissions.edit', $p);
                    $deleteUrl = route('admin.permissions.destroy', $p);
                    return '<span class="badge ' . $class . ' me-1 mb-1 d-inline-flex align-items-center gap-1">'
                        . '<a href="javascript:void(0)" class="text-reset text-decoration-none js-edit-permission" data-url="' . e($editUrl) . '" title="Edit ' . e($p->name) . '">' . e(ucwords(str_replace(['_', '-'], ' ', $action))) . '</a>'
                        . '<a href="javascript:void(0)" class="text-reset js-delete-permission ms-1" data-url="' . e($deleteUrl) . '" data-name="' . e($p->name) . '" title="Delete ' . e($p->name) . '" style="line-height:1">&times;</a>'
                        . '</span>';
                })->implode(' ');

                $roles = $items->flatMap(fn ($p) => $p->roles)->unique('id')->take(5);
                $roleBadges = $roles->map(function ($role) {
                    $class = $role->name === 'Super Admin' ? 'bg-label-danger' : 'bg-label-primary';
                    return '<span class="badge ' . $class . ' me-1 mb-1">' . e($role->name) . '</span>';
                })->implode(' ');
                $totalRoles = $items->flatMap(fn ($p) => $p->roles)->unique('id')->count();
                if ($totalRoles > 5) {
                    $roleBadges .= ' <span class="badge bg-label-secondary mb-1">+' . ($totalRoles - 5) . '</span>';
                }

                return [
                    'module' => '<span class="fw-semibold text-capitalize">' . e(str_replace(['-', '_'], ' ', $group)) . ' Management</span><div class="small text-muted">' . $items->count() . ' permission(s)</div>',
                    'permissions' => $badges,
                    'assigned_to' => $roleBadges ?: '<span class="text-muted">Unassigned</span>',
                    'created_at' => optional($items->max('created_at'))->format('d M Y, h:i A'),
                ];
            })->values();

            return DataTables::of($rows)
                ->rawColumns(['module', 'permissions', 'assigned_to'])
                ->make(true);
        }

        return view('admin.permissions.index');
    }

    public function create()
    {
        return view('admin.permissions.form', ['permission' => new Permission()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'custom' => ['nullable', 'string', 'max:120'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'max:50'],
        ]);

        $base = \Illuminate\Support\Str::of($data['name'])
            ->trim()
            ->lower()
            ->replace([' ', '-'], '_')
            ->toString();
        $base = preg_replace('/[^a-z0-9_.]/', '', $base);
        $base = trim($base, '._');

        if ($base === '') {
            return response()->json(['message' => 'Invalid permission name.', 'errors' => ['name' => ['Please enter a valid permission name.']]], 422);
        }

        $actions = collect($data['permissions'] ?? [])->filter()->map(function ($action) {
            $action = \Illuminate\Support\Str::of($action)->trim()->lower()->replace([' ', '-'], '_')->toString();
            return preg_replace('/[^a-z0-9_]/', '', $action);
        })->filter()->unique()->values();

        $custom = \Illuminate\Support\Str::of($data['custom'] ?? '')->trim()->lower()->replace([' ', '-'], '_')->toString();
        $custom = preg_replace('/[^a-z0-9_]/', '', $custom);
        if ($custom !== '') {
            $actions = $actions->push($custom)->unique()->values();
        }

        if ($actions->isEmpty()) {
            return response()->json(['message' => 'Select at least one permission action or enter a custom permission.', 'errors' => ['permissions' => ['Select at least one permission action or enter a custom permission.']]], 422);
        }

        $created = [];
        $skipped = [];
        foreach ($actions as $action) {
            $name = $base . '.' . $action;
            $exists = Permission::where('name', $name)->where('guard_name', 'web')->exists();
            if ($exists) {
                $skipped[] = $name;
                continue;
            }
            $p = Permission::create(['name' => $name, 'guard_name' => 'web']);
            $created[] = $name;
            activity()->causedBy($request->user())->performedOn($p)->log('Permission created');
        }

        if (empty($created) && !empty($skipped)) {
            return response()->json([
                'message' => 'All selected permissions already exist.',
                'errors' => ['name' => ['All selected permissions already exist for this module.']]
            ], 422);
        }

        $message = count($created) . ' permission(s) created.';
        if (!empty($skipped)) {
            $message .= ' ' . count($skipped) . ' already existed and were skipped.';
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'created' => $created, 'skipped' => $skipped]);
        }
        return redirect()->route('admin.permissions.index')->with('success', $message);
    }

    public function edit(Request $request, Permission $permission)
    {
        if ($request->expectsJson()) {
            $rolesCount = $permission->roles()->count();
            return response()->json(['permission' => [
                'id' => $permission->id,
                'name' => $permission->name,
                'roles_count' => $rolesCount,
                'update_url' => route('admin.permissions.update', $permission),
            ]]);
        }
        return view('admin.permissions.form', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:permissions,name,' . $permission->id],
        ]);

        $permission->update(['name' => $data['name']]);
        activity()->causedBy($request->user())->performedOn($permission)->log('Permission updated');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Permission updated.', 'permission' => ['id' => $permission->id, 'name' => $permission->name]]);
        }
        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated.');
    }

    public function destroy(Request $request, Permission $permission)
    {
        $rolesCount = $permission->roles()->count();
        $usersCount = method_exists($permission, 'users') ? $permission->users()->count() : 0;
        if ($rolesCount > 0 || $usersCount > 0) {
            $msg = 'This permission is assigned to roles/users and cannot be deleted safely. Remove it from roles first.';
            if ($request->expectsJson()) return response()->json(['message' => $msg], 422);
            return back()->with('error', $msg);
        }

        $permission->delete();
        if ($request->expectsJson()) return response()->json(['message' => 'Permission deleted.']);
        return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted.');
    }
}
