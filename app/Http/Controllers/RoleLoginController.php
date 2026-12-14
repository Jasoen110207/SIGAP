<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    /**
     * Menampilkan halaman login sesuai role.
     */
    public function create(Request $request, string $role = 'user'): View|RedirectResponse
    {
        $role = $this->normalizeRole($role, $request);

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $routeName = match ($role) {
            User::ROLE_ADMIN => 'admin.login',
            User::ROLE_PETUGAS => 'petugas.login',
            default => 'login',
        };

        $currentRoute = $request->route()?->getName();
        if ($currentRoute && $routeName !== $currentRoute) {
            return redirect()->route($routeName);
        }

        $view = match ($role) {
            User::ROLE_ADMIN => 'auth.login-admin',
            User::ROLE_PETUGAS => 'auth.login-petugas',
            default => 'auth.login-warga',
        };

        return view($view, ['role' => $role]);
    }

    /**
     * Memproses login sesuai role.
     */
    public function store(Request $request, string $role = 'user'): RedirectResponse
    {
        $role = $this->normalizeRole($role, $request);

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'login_token' => ['nullable', 'string', 'max:255'],
        ]);

        $email = Str::lower($validated['email']);
        $throttleKey = $role.'|'.$email.'|'.$request->ip();

        // Batasi percobaan login berulang (mencegah tebak-tebak password).
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->audit('auth.login_blocked', null, 'Login diblokir sementara karena terlalu banyak percobaan.', $email, $role, $request);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        $user = User::where('email', $validated['email'])
            ->where('role', $role)
            ->first();

        // 1. Password harus cocok.
        if (! $user instanceof User || ! Hash::check((string) $validated['password'], (string) $user->password)) {
            return $this->fail($throttleKey, $user, 'Email atau password salah.', $email, $role, $request);
        }

        // 2. Akun harus aktif.
        if (! $user->is_active) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            $this->audit('auth.login_failed', $user, 'Login ditolak karena akun dinonaktifkan.', $email, $role, $request);

            return back()
                ->withErrors(['email' => 'Akun Anda dinonaktifkan. Silakan hubungi admin kelurahan.'])
                ->onlyInput('email');
        }

        // 3. Petugas wajib memasukkan token login yang sesuai.
        if ($role === User::ROLE_PETUGAS) {
            $token = (string) ($validated['login_token'] ?? '');
            $stored = (string) $user->login_token;

            $tokenValid = $this->loginTokenMatches($token, $stored);

            if (! $tokenValid) {
                return $this->fail($throttleKey, $user, 'Token login petugas tidak sesuai.', $email, $role, $request);
            }
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $this->audit('auth.login', $user, 'Login berhasil.', $email, $role, $request);

        if ($user->passwordExpiredForDemo()) {
            return redirect()->route('password.change')
                ->with('error', 'Password Anda sudah melewati masa berlaku demo 5 detik. Silakan ganti password terlebih dahulu.');
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    /**
     * Catat percobaan gagal dan kembalikan pesan umum (tidak membocorkan mana yang salah).
     */
    private function fail(string $throttleKey, ?User $user, string $reason, string $email, string $role, Request $request): RedirectResponse
    {
        RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

        $this->audit('auth.login_failed', $user, 'Login gagal: '.$reason, $email, $role, $request);

        return back()
            ->withErrors(['email' => 'Email, password, atau akses tidak sesuai untuk halaman ini.'])
            ->onlyInput('email');
    }

    private function audit(string $action, ?User $user, string $description, string $email, string $role, Request $request): void
    {
        app(AuditLogger::class)->log(
            $action,
            'user',
            $user?->id,
            $description,
            null,
            ['email' => $email, 'role_halaman' => $role, 'ip_address' => $request->ip()]
        );
    }

    private function loginTokenMatches(string $token, string $stored): bool
    {
        if ($token === '' || $stored === '') {
            return false;
        }

        $passwordInfo = password_get_info($stored);

        if (($passwordInfo['algo'] ?? null) !== null && ($passwordInfo['algoName'] ?? 'unknown') !== 'unknown') {
            return password_verify($token, $stored);
        }

        return hash_equals($stored, $token);
    }

    protected function normalizeRole(string $role, Request $request): string
    {
        $routeRole = $request->route('role');

        if (is_string($routeRole) && in_array($routeRole, [User::ROLE_USER, User::ROLE_PETUGAS, User::ROLE_ADMIN], true)) {
            return $routeRole;
        }

        return in_array($role, [User::ROLE_USER, User::ROLE_PETUGAS, User::ROLE_ADMIN], true)
            ? $role
            : User::ROLE_USER;
    }
}
