<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

/**
 * Let a request through only with a valid Supabase access token (like the lecture's "protect" middleware).
 */
class SupabaseAuthenticated
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->session()->get('supabase.access_token');

        // shortcut: no refresh-token flow, so visitors log in again when the 1-hour token expires; add one if that annoys users.
        $isValid = $token && Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->withToken($token)
            ->get(config('services.supabase.url').'/auth/v1/user')
            ->successful();

        if (! $isValid) {
            $request->session()->forget('supabase');

            return to_route('login')->with('error', $token ? 'Sesi kamu sudah habis. Silakan masuk lagi.' : 'Masuk dulu untuk memesan tiket.');
        }

        return $next($request);
    }
}
