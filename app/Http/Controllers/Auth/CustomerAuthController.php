<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class CustomerAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            if (Auth::guard('web')->user()->role === 'pelanggan') {
                return redirect()->route('home');
            }

            Auth::guard('web')->logout();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            if (Auth::guard('web')->user()->role === 'pelanggan') {
                return redirect()->route('home');
            }

            Auth::guard('web')->logout();
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('web')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'pelanggan',
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai, atau akun ini bukan akun pelanggan.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'regex:/^[^@\s]+@[^@\s]+\.[A-Za-z]{2,}$/', 'max:150', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'regex:/^(0|62)[0-9]+$/', 'min:9', 'max:15'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 50 karakter.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi (tanpa angka atau simbol).',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email wajib mengandung @ dan domain yang valid (contoh: .com atau .id).',
            'email.unique' => 'Email sudah terdaftar.',

            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP hanya boleh berupa angka dan wajib diawali 0 atau 62.',
            'no_hp.min' => 'Nomor HP minimal 9 digit.',
            'no_hp.max' => 'Nomor HP maksimal 15 digit.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.mixed' => 'Kata sandi wajib mengandung kombinasi huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi wajib mengandung minimal satu angka.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
        ]);

        event(new Registered($user));
        Auth::guard('web')->login($user);

        return redirect()->route('verification.notice');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google gagal atau dibatalkan. Silakan coba kembali.',
            ]);
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            if ($user->role !== 'pelanggan') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Email ini terdaftar sebagai administrator dan tidak dapat login lewat Google.',
                ]);
            }

            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role' => 'pelanggan',
                'email_verified_at' => now(),
            ]);
        }

        Auth::guard('web')->login($user, true);

        return redirect()->intended(route('home'));
    }

    public function verifyNotice(): View
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('home')->with('success', 'Email berhasil diverifikasi.');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user('web')->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        $request->user('web')->sendEmailVerificationNotification();

        return back()->with('success', 'Tautan verifikasi baru telah dikirim ke email Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
