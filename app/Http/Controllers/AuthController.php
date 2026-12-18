<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function show(Request $request)
    {
        return view('auth.form', ['register' => $request->routeIs('register')]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $response = $this->supabase('signup?redirect_to=' . urlencode(route('login')), ['email' => $data['email'], 'password' => $data['password']]);

        if ($response->failed()) {
            throw ValidationException::withMessages(['email' => $response->json('msg') ?? 'Pendaftaran gagal.']);
        }

        // Without "Confirm email" Supabase returns a session right away.
        if ($response->json('access_token')) {
            return $this->signIn($request, $response->json('user'));
        }

        return redirect()->route('login')->with('success', 'Cek email Anda untuk konfirmasi akun, lalu login.');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        $response = $this->supabase('token?grant_type=password', ['email' => $data['email'], 'password' => $data['password']]);

        if ($response->failed()) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah, atau email belum dikonfirmasi.']);
        }

        return $this->signIn($request, $response->json('user'));
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function supabase(string $path, array $body)
    {
        $cfg = config('services.supabase');

        return Http::withHeaders(['apikey' => $cfg['anon_key']])->timeout(15)->post($cfg['url'] . '/auth/v1/' . $path, $body);
    }

    private function signIn(Request $request, array $user)
    {
        $request->session()->regenerate();
        $request->session()->put('sb_user', [
            'id' => $user['id'],
            'email' => $user['email'],
            // app_metadata can only be set server-side, unlike user_metadata.
            'is_admin' => ($user['app_metadata']['role'] ?? null) === 'admin',
        ]);

        return redirect()->intended(route('home'));
    }
}
