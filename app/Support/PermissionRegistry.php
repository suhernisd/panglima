<?php

namespace App\Support;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionRegistry
{
    /**
     * Mendaftarkan modul beserta daftar permission-nya.
     */
    public function register(
        string $moduleName,
        string $displayName,
        array $permissions,
        ?string $description = null,
        ?string $icon = null,
        int $sortOrder = 0
    ): Module {
        return DB::transaction(function () use (
            $moduleName,
            $displayName,
            $permissions,
            $description,
            $icon,
            $sortOrder
        ) {
            $module = Module::updateOrCreate(
                ['name' => $moduleName],
                [
                    'display_name' => $displayName,
                    'description' => $description,
                    'icon' => $icon,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );

            foreach ($permissions as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission['name']],
                    [
                        'module_id' => $module->id,
                        'display_name' => $permission['display_name'],
                        'description' => $permission['description'] ?? null,
                    ]
                );
            }

            return $module;
        });
    }
}
