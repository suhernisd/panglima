<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use RuntimeException;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('panglima.home');
        }

        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Normalisasi email
        $request->merge([
            'email' => strtolower(trim($request->input('email', ''))),
        ]);

        // Validasi seluruh input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                'unique:users,email',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:25',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(10)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk ke akun PANGLIMA Anda.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Cari role bawaan anggota
        $memberRole = Role::where('name', 'member')->first();

        if (!$memberRole) {
            throw new RuntimeException(
                'Role member belum tersedia. Silakan buat role member terlebih dahulu.'
            );
        }

        // Buat akun dan hubungkan dengan role member
        $user = DB::transaction(function () use ($validated, $memberRole) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'is_active' => true,
                'public_id' => (string) Str::uuid(),
            ]);

            $user->roles()->sync([$memberRole->id]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('panglima.home')
            ->with('success', 'Selamat bergabung di PANGLIMA!');
    }
}
