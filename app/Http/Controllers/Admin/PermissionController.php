<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('module')
            ->orderBy('module_id')
            ->orderBy('display_name')
            ->paginate(15);

        return view('admin.permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('admin.permissions.form', [
            'permission' => new Permission(),
            'modules' => Module::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('display_name')
                ->get(),
            'pageTitle' => 'Tambah Permission',
        ]);
    }


    public function store(Request $request)
    {
        $request->merge([
            'is_coming_soon' => $request->boolean('is_coming_soon'),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9._-]+$/',
                'unique:permissions,name',
            ],
            'display_name' => [
                'required',
                'string',
                'max:150',
            ],
            'route_name' => [
                'nullable',
                'string',
                'max:150',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_coming_soon' => [
                'boolean',
            ],
            'module_id' => [
                'required',
                'exists:modules,id',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        Permission::create($validated);

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil ditambahkan.');
    }


    public function edit(Permission $permission)
    {
        $modules = Module::where('is_active', true)
            ->orWhere('id', $permission->module_id)
            ->orderBy('sort_order')
            ->orderBy('display_name')
            ->get();

        return view('admin.permissions.form', [
            'permission' => $permission,
            'modules' => $modules,
            'pageTitle' => 'Edit Permission',
        ]);
    }


    public function update(Request $request, Permission $permission)
    {
        $request->merge([
            'is_coming_soon' => $request->boolean('is_coming_soon'),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9._-]+$/',
                Rule::unique('permissions', 'name')->ignore($permission->id),
            ],
            'display_name' => [
                'required',
                'string',
                'max:150',
            ],
            'route_name' => [
                'nullable',
                'string',
                'max:150',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_coming_soon' => [
                'boolean',
            ],
            'module_id' => [
                'required',
                'exists:modules,id',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $permission->update($validated);

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }


    public function destroy(Permission $permission)
    {
        if ($permission->roles()->exists()) {
            return back()->with(
                'error',
                'Permission tidak dapat dihapus karena masih digunakan oleh role.'
            );
        }

        $permission->delete();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
