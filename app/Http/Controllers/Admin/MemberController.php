<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    /**
     * Mengambil data admin yang sedang login.
     */
    private function currentAdmin(): User
    {
        /** @var User $admin */
        $admin = Auth::user();

        return $admin;
    }

    /**
     * Menampilkan daftar anggota PANGLIMA.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->with([
                'roles',
                'memberProfile',
            ]);

        // Pencarian nama, email, atau nomor telepon.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter status akun.
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $members = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    /**
     * Menampilkan halaman pengaturan role anggota.
     */
    public function editRoles(User $user)
    {
        $user->load('roles');

        $roles = Role::query()
            ->orderBy('display_name')
            ->get();

        return view('admin.members.roles', compact('user', 'roles'));
    }

    /**
     * Menyimpan perubahan role anggota.
     */
    public function updateRoles(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('roles', 'id'),
            ],
        ]);

        $selectedRoles = Role::whereIn('id', $validated['roles'])
            ->get();

        // Super Admin tidak boleh kehilangan role Super Admin.
        if (
            $user->hasRole('super_admin') &&
            !$selectedRoles->contains('name', 'super_admin')
        ) {
            return back()->withErrors([
                'roles' => 'Role Super Admin tidak boleh dihapus dari akun Super Admin melalui halaman ini.',
            ])->withInput();
        }

        // Hanya Super Admin yang boleh memberikan role Super Admin.
        if (
            !$this->currentAdmin()->hasRole('super_admin') &&
            $selectedRoles->contains('name', 'super_admin')
        ) {
            abort(403, 'Hanya Super Admin yang dapat memberikan role Super Admin.');
        }

        DB::transaction(function () use ($user, $validated) {
            $user->roles()->sync($validated['roles']);
        });

        return redirect()
            ->route('admin.members.roles.edit', $user->id)
            ->with('success', 'Role anggota berhasil diperbarui.');
    }

    /**
     * Reset password anggota dengan password sementara.
     */
    public function resetPassword(User $user)
    {
        // Admin tidak boleh mereset password akunnya sendiri.
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'password' => 'Gunakan pengaturan akun sendiri untuk mengganti password.',
            ]);
        }

        // Admin biasa tidak boleh mereset password Super Admin.
        if (
            $user->hasRole('super_admin') &&
            !$this->currentAdmin()->hasRole('super_admin')
        ) {
            abort(403, 'Hanya Super Admin yang dapat mereset password akun Super Admin.');
        }

        // Membuat password sementara.
        $temporaryPassword = Str::password(12);

        $user->password = Hash::make($temporaryPassword);
        $user->must_change_password = true;
        $user->save();

        // Password sementara hanya ditampilkan melalui flash session.
        return redirect()
            ->route('admin.members.index')
            ->with('temporary_password', $temporaryPassword)
            ->with('temporary_password_user', $user->name)
            ->with('success', 'Password anggota berhasil direset.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun anggota.
     */
    public function toggleStatus(User $user)
    {
        // Admin tidak boleh menonaktifkan akunnya sendiri.
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'status' => 'Anda tidak dapat menonaktifkan akun sendiri.',
            ]);
        }

        // Admin biasa tidak boleh mengubah status akun Super Admin.
        if (
            $user->hasRole('super_admin') &&
            !$this->currentAdmin()->hasRole('super_admin')
        ) {
            abort(403, 'Hanya Super Admin yang dapat mengubah status akun Super Admin.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'Akun anggota berhasil diaktifkan.'
            : 'Akun anggota berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.members.index')
            ->with('success', $message);
    }

    public function generatePublicId(User $user)
    {
        // Jika sudah punya ID publik, jangan membuat ID baru.
        if (!empty($user->public_id)) {
            return back()->with(
                'info',
                'Anggota ini sudah memiliki ID Publik.'
            );
        }

        // Buat UUID dan simpan.
        $user->public_id = (string) Str::uuid();
        $user->save();

        return back()->with(
            'success',
            'ID Publik berhasil dibuat untuk anggota.'
        );
    }
}
