<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('panglima.home');
        }

        return view('auth.login');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = Str::lower(trim($validated['email']));
        $key = Str::lower($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
        ];

        // Periksa email dan password terlebih dahulu.
        if (!Auth::validate($credentials)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        // Ambil akun setelah kredensial terbukti benar.
        $user = \App\Models\User::where('email', $email)->first();

        // Akun nonaktif tidak boleh masuk.
        if (!$user || !$user->is_active) {
            RateLimiter::clear($key);

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.',
            ]);
        }

        // Login hanya untuk akun aktif.
        Auth::login($user, $request->boolean('remember'));

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('panglima.home'));
    }


    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('panglima.landing');
    }
}
?>