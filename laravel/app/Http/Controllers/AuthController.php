<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

/**
 * Sign up, log in and log out through Supabase Auth (Week 11), using its REST API.
 */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth', ['mode' => 'login']);
    }

    public function showRegister(): View
    {
        return view('auth', ['mode' => 'register']);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Supabase emails a verification link that brings the visitor back to the login page.
        $response = $this->supabaseAuth()->post('/signup?redirect_to='.urlencode(route('login')), [
            'email' => $validated['email'],
            'password' => $validated['password'],
            'data' => ['display_name' => $validated['name']],
        ]);

        if ($response->failed()) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', $this->messageFor($response->json('error_code')));
        }

        return to_route('login')
            ->with('success', 'Akun dibuat. Buka email '.$validated['email'].' dan klik link verifikasi, lalu masuk di sini.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $response = $this->supabaseAuth()->post('/token?grant_type=password', $credentials);

        if ($response->failed()) {
            return back()->withInput($request->only('email'))
                ->with('error', $this->messageFor($response->json('error_code')));
        }

        $request->session()->regenerate();
        $request->session()->put('supabase', [
            'access_token' => $response->json('access_token'),
            'email' => $response->json('user.email'),
            'name' => $response->json('user.user_metadata.display_name'),
        ]);

        return to_route('registrations.create');
    }

    public function logout(Request $request): RedirectResponse
    {
        $token = $request->session()->get('supabase.access_token');

        if ($token) {
            $this->supabaseAuth()->withToken($token)->post('/logout');
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login')->with('success', 'Kamu sudah keluar.');
    }

    private function supabaseAuth(): PendingRequest
    {
        return Http::baseUrl(config('services.supabase.url').'/auth/v1')
            ->withHeaders(['apikey' => config('services.supabase.key')]);
    }

    private function messageFor(?string $errorCode): string
    {
        return match ($errorCode) {
            'invalid_credentials' => 'Email atau password salah.',
            'email_not_confirmed' => 'Email belum diverifikasi. Klik link di email dari Supabase dulu.',
            'user_already_exists' => 'Email ini sudah terdaftar. Silakan masuk.',
            'weak_password' => 'Password terlalu lemah. Pakai minimal 6 karakter.',
            'over_email_send_rate_limit' => 'Terlalu banyak email verifikasi dikirim. Coba lagi beberapa menit lagi.',
            default => 'Server login sedang bermasalah. Coba lagi sebentar lagi.',
        };
    }
}
