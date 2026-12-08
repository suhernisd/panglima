<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')
            ->orderByRaw("
                CASE name
                    WHEN 'super_admin' THEN 1
                    WHEN 'admin' THEN 2
                    WHEN 'member' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('display_name')
            ->paginate(12);

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.form', [
            'role' => new Role(),
            'pageTitle' => 'Tambah Role',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z0-9_-]+$/',
                'unique:roles,name',
            ],
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Role::create($validated);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('admin.roles.form', [
            'role' => $role,
            'pageTitle' => 'Edit Role',
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        // Nama role inti tidak boleh diubah melalui form.
        if (in_array($role->name, ['super_admin', 'admin', 'member'], true)) {
            $validated['name'] = $role->name;
        }

        $validated['is_active'] = $request->boolean('is_active');

        $role->update($validated);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function permissions(Role $role)
    {
        $modules = Module::with([
            'permissions' => function ($query) use ($role) {
                $query->withExists([
                    'roles as assigned_to_role' => function ($roleQuery) use ($role) {
                        $roleQuery->where('roles.id', $role->id);
                    },
                ])->orderBy('display_name');
            },
        ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('display_name')
            ->get();

        return view('admin.roles.permissions', compact('role', 'modules'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        if ($role->name === 'super_admin') {
            return back()->with(
                'error',
                'Permission Super Admin tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.permissions', $role)
            ->with('success', 'Hak akses role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['super_admin', 'admin', 'member'], true)) {
            return back()->with(
                'error',
                'Role utama PANGLIMA tidak dapat dihapus.'
            );
        }

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'Role tidak dapat dihapus karena masih digunakan pengguna.'
            );
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
