
@php
    use App\Models\Module;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Ambil seluruh modul dan permission
    |--------------------------------------------------------------------------
    */

    $modules = Module::query()
        ->where('is_active', true)
        ->with(['permissions' => function ($query) {
            $query->orderBy('display_name');
        }])
        ->orderBy('sort_order')
        ->orderBy('display_name')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Dashboard ditampilkan sebagai menu langsung
    |--------------------------------------------------------------------------
    */

    $dashboardModule = $modules->firstWhere('name', 'dashboard');

    $dashboardPermission = $dashboardModule
        ? $dashboardModule->permissions->firstWhere('name', 'admin.access')
        : null;

    $showDashboard = $dashboardPermission
        && $user
        && $user->hasPermissionTo($dashboardPermission->name)
        && !$dashboardPermission->is_coming_soon
        && $dashboardPermission->route_name
        && Route::has($dashboardPermission->route_name);

    /*
    |--------------------------------------------------------------------------
    | Filter kelompok menu dan submenu
    |--------------------------------------------------------------------------
    */

    $visibleGroups = $modules
        ->reject(fn ($module) => $module->name === 'dashboard')
        ->map(function ($module) use ($user) {

            $module->visible_permissions = $module->permissions
                ->filter(function ($permission) use ($user) {

                    if (!$user || !$user->hasPermissionTo($permission->name)) {
                        return false;
                    }

                    if ($permission->is_coming_soon) {
                        return true;
                    }

                    return $permission->route_name
                        && Route::has($permission->route_name);
                })
                ->values();

            return $module;
        })
        ->filter(fn ($module) => $module->visible_permissions->isNotEmpty())
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Fungsi pemeriksaan menu aktif
    |--------------------------------------------------------------------------
    */

    $isMenuActive = function ($routeName) {
        if (!$routeName) {
            return false;
        }

        $activePattern = Str::endsWith($routeName, '.index')
            ? Str::beforeLast($routeName, '.') . '.*'
            : $routeName;

        return request()->routeIs($activePattern);
    };
@endphp


<aside class="admin-sidebar">

    <details class="admin-nav-details" open>

        <summary class="admin-nav-toggle">
            <i class="bi bi-list"></i>
            Menu Portal Admin
            <i class="bi bi-chevron-down"></i>
        </summary>

        <div class="admin-nav-content">

            <div class="admin-nav-heading">
                <span class="admin-nav-label">PORTAL ADMIN</span>
                <strong>Pengelolaan PANGLIMA</strong>
            </div>

            <nav class="admin-nav-links">

                {{-- DASHBOARD --}}
                @if($showDashboard)
                    <a
                        href="{{ route($dashboardPermission->route_name) }}"
                        class="admin-nav-link {{ request()->routeIs($dashboardPermission->route_name) ? 'active' : '' }}"
                    >
                        <i class="{{ $dashboardPermission->icon ?: 'bi bi-speedometer2' }}"></i>
                        <span>{{ $dashboardPermission->display_name }}</span>
                    </a>
                @endif


                {{-- KELOMPOK MENU DINAMIS --}}
                @foreach($visibleGroups as $group)

                    @php
                        $groupActive = $group->visible_permissions->contains(
                            fn ($permission) =>
                                !$permission->is_coming_soon
                                && $isMenuActive($permission->route_name)
                        );
                    @endphp

                    <details
                        class="admin-nav-group"
                        name="admin-navigation"
                        {{ $groupActive ? 'open' : '' }}
                    >

                        <summary>
                            <i class="{{ $group->icon ?: 'bi bi-grid' }}"></i>

                            <span>{{ $group->display_name }}</span>

                            <i class="bi bi-chevron-down admin-nav-chevron"></i>
                        </summary>

                        <div class="admin-nav-submenu">

                            @foreach($group->visible_permissions as $permission)

                                @php
                                    $itemActive = !$permission->is_coming_soon
                                        && $isMenuActive($permission->route_name);

                                    $itemIcon = $permission->icon ?: 'bi bi-circle';
                                @endphp

                                @if($permission->is_coming_soon)

                                    <div class="admin-nav-link">
                                        <i class="{{ $itemIcon }}"></i>

                                        <span>{{ $permission->display_name }}</span>

                                        <small>Segera</small>
                                    </div>

                                @else

                                    <a
                                        href="{{ route($permission->route_name) }}"
                                        class="admin-nav-link {{ $itemActive ? 'active' : '' }}"
                                    >
                                        <i class="{{ $itemIcon }}"></i>

                                        <span>{{ $permission->display_name }}</span>
                                    </a>

                                @endif

                            @endforeach

                        </div>

                    </details>

                @endforeach


                {{-- JIKA TIDAK ADA MENU --}}
                @if(!$showDashboard && $visibleGroups->isEmpty())
                    <div class="admin-nav-link">
                        <i class="bi bi-info-circle"></i>
                        <span>Belum ada menu yang dapat diakses.</span>
                    </div>
                @endif

            </nav>

        </div>

    </details>

</aside>
