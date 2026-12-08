<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;


class PasswordChangeController extends Controller
{
    /**
     * Menampilkan halaman ganti password.
     */
    public function edit()
    {
        return view('auth.change-password');
    }

    /**
     * Memproses penggantian password.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)
                    ->letters()
                    ->numbers(),
            ],
        ], [
            'current_password.current_password' =>
                'Password sementara yang dimasukkan tidak sesuai.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',

            'password.different' =>
                'Password baru harus berbeda dari password lama.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->password = Hash::make($validated['password']);
        $user->must_change_password = false;
        $user->save();

        return redirect()
            ->route('panglima.home')
            ->with('success', 'Password berhasil diperbarui. Selamat menggunakan PANGLIMA.');
    }
}
