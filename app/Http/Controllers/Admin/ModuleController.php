<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::withCount('permissions')
            ->orderBy('sort_order')
            ->orderBy('display_name')
            ->paginate(15);

        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('admin.modules.form', [
            'module' => new Module(),
            'pageTitle' => 'Tambah Modul',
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
                'unique:modules,name',
            ],
            'display_name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Module::create($validated);

        return redirect()
            ->route('admin.modules.index')
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(Module $module)
    {
        return view('admin.modules.form', [
            'module' => $module,
            'pageTitle' => 'Edit Modul',
        ]);
    }

    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('modules', 'name')->ignore($module->id),
            ],
            'display_name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $module->update($validated);

        return redirect()
            ->route('admin.modules.index')
            ->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Module $module)
    {
        if ($module->permissions()->exists()) {
            return back()->with(
                'error',
                'Modul tidak dapat dihapus karena masih memiliki permission. Hapus atau pindahkan permission terlebih dahulu.'
            );
        }

        $module->delete();

        return redirect()
            ->route('admin.modules.index')
            ->with('success', 'Modul berhasil dihapus.');
    }
}
