<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request - Connected to Database Tabel Login
     */
    public function login(Request $request)
    {
        $username = trim($request->input('username'));
        $password = trim($request->input('password'));

        // Validasi
        if (empty($username) || empty($password)) {
            return back()->withErrors([
                'username' => 'Username dan password harus diisi.',
            ])->onlyInput('username');
        }

        // Cari user dari tabel login di database
        $user = DB::table('login')
                  ->where('username', $username)
                  ->first();

        // Check user dan password (case-insensitive comparison)
        if ($user && strtoupper(trim($user->password)) === strtoupper($password)) {
            // Login berhasil - simpan ke session
            $role = $this->resolveRole($user->username, $user->role ?? null);

            $displayName = $this->resolveDisplayName($user->username, $role);

            session(['user' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $role,
                'name' => $displayName,
            ]]);

            ActivityLog::create([
                'user_id' => $user->id,
                'user_name' => $displayName,
                'action' => 'login',
                'subject_type' => 'user',
                'subject_id' => $user->id,
                'description' => sprintf('User %s berhasil login ke sistem.', $user->username),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->intended('/dashboard');
        }

        ActivityLog::create([
            'user_id' => $user->id ?? null,
            'user_name' => $user->username ?? 'Unknown',
            'action' => 'failed_login',
            'subject_type' => 'user',
            'subject_id' => $user->id ?? null,
            'description' => sprintf('Gagal login untuk user %s.', $username),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        session()->forget('user');
        session()->invalidate();
        session()->regenerateToken();

        ActivityLog::create([
            'user_id' => session('user.id'),
            'user_name' => session('user.name', 'Administrator'),
            'action' => 'logout',
            'subject_type' => 'user',
            'subject_id' => session('user.id'),
            'description' => sprintf('User %s berhasil logout dari sistem.', session('user.username')),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect('/login');
    }

    private function resolveDisplayName(string $username, string $role): string
    {
        return match ($role) {
            'admin' => $username === 'admin' ? 'Administrator' : ucfirst($username),
            default => ucfirst($username),
        };
    }

    private function resolveRole(string $username, ?string $role): string
    {
        return 'admin';
    }
}

    

