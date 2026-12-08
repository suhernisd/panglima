<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use App\Models\Permission;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'members' => User::count(),
            'modules' => Module::count(),
            'active_modules' => Module::where('is_active', true)->count(),
            'permissions' => Permission::count(),
        ];

        $modules = Module::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('display_name')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'statistics',
            'modules'
        ));
    }
}
