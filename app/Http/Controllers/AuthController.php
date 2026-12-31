<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
    // public function login(Request $request) 
    // {
    //     $request->validate([
    //         'email' => 'required|email|max:50',
    //         'password' => 'required|max:50',
    //     ]);
    //     // 
    //     if(Auth::attempt($request->only('email', 'password'), $request->remember)) 
    //     {
    //         if(Auth::user()->role == 'customer') return redirect('/customer');
    //         return redirect('/dashboard');   
    //     }
    //     // 
    //     return back()->with('failed', 'Email atau password salah');
    // }

    // Menampilkan halaman form login
    public function showLoginForm()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Masuk Akun'
        ];

        return Inertia::render('Auth/Login', $data);
    }

    // Menampilkan halaman form register
    public function showRegisterForm()
    {
        return Inertia::render('Auth/Register', [
            'title' => 'Cipta Sinergi Sejahtera - Daftar Akun',
        ]);
    }

    // Memproses pendaftaran akun baru
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:50', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:50', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        try {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'status' => 'active',
                'password' => $validated['password'],
            ]);

            \Spatie\Permission\Models\Role::firstOrCreate([
                'name' => 'customer',
                'guard_name' => 'web',
            ]);
            $user->assignRole('customer');

            Auth::login($user);
            $request->session()->regenerate();

            session([
                'auth_current_password_enc' => \Illuminate\Support\Facades\Crypt::encryptString((string) $validated['password']),
                'auth_current_password_uid' => $user->user_id,
            ]);

            UserLog::record(
                $user->user_id,
                'register',
                "User {$user->name} ({$user->email}) mendaftar akun baru (IP: {$request->ip()})."
            );

            return $this->authenticated($request, $user);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Gagal mendaftarkan akun. Pastikan database aktif atau hubungi administrator.',
            ])->onlyInput('name', 'email');
        }
    }

    // Memproses data login
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:50'],
            'password' => ['required', 'max:50'],
        ]);

        // 2. Coba login
        try {
            if (Auth::attempt($credentials, $request->remember)) {
                $user = Auth::user();

                // Pengecekan status akun (active, inactive, banned)
                if ($user->status === 'banned') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'email' => 'Akun Anda telah diblokir (Banned) oleh administrator. Silakan hubungi tim support kami.',
                    ])->onlyInput('email');
                }

                if ($user->status === 'inactive') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'email' => 'Akun Anda saat ini sedang nonaktif (Inactive). Silakan hubungi administrator untuk mengaktifkannya.',
                    ])->onlyInput('email');
                }

                $request->session()->regenerate();

                session([
                    'auth_current_password_enc' => \Illuminate\Support\Facades\Crypt::encryptString((string) $request->password),
                    'auth_current_password_uid' => $user->user_id,
                ]);

                try {
                    UserLog::record(
                        $user->user_id,
                        'login',
                        "User {$user->name} ({$user->email}) login ke sistem (IP: {$request->ip()})."
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('UserLog record failed on login: ' . $e->getMessage());
                }

                try {
                    // Jika user_id terkoneksi FK dengan tabel customer, pastikan role Spatie-nya customer
                    if ($user->customer()->exists()) {
                        \Spatie\Permission\Models\Role::firstOrCreate([
                            'name' => 'customer',
                            'guard_name' => 'web',
                        ]);
                        if (!$user->hasRole('customer')) {
                            $user->syncRoles(['customer']);
                        }
                    } else {
                        // Sinkronkan role Spatie langsung dari tabel user_level (via user_profile.user_level_id)
                        $user->loadMissing('profile.userLevel');
                        $userLevel = $user->profile?->userLevel;
                        if ($userLevel) {
                            $primaryRole = $userLevel->resolveSpatieRoleName();
                            $userLevel->syncSpatieRole();

                            $rolesToSync = [$primaryRole];
                            $routeRole = $userLevel->resolveRouteGroupRole();
                            if ($routeRole && $routeRole !== $primaryRole) {
                                \Spatie\Permission\Models\Role::firstOrCreate([
                                    'name' => $routeRole,
                                    'guard_name' => 'web',
                                ]);
                                $rolesToSync[] = $routeRole;
                            }

                            $user->syncRoles($rolesToSync);
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Role sync failed on login: ' . $e->getMessage());
                }

                // 3. Alihkan user berdasarkan user_level / Role Spatie mereka
                return $this->authenticated($request, $user);
            }
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Gagal terhubung ke database. Pastikan database aktif atau hubungi administrator.',
            ])->onlyInput('email');
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Resolve path dashboard default berdasarkan customer / user_level / Role Spatie
    public static function resolveDashboardPath(?User $user): string
    {
        if (!$user) {
            return '/login';
        }

        if ($user->customer()->exists() || $user->hasRole('customer')) {
            return '/customer/dashboard';
        }

        $user->loadMissing('profile.userLevel');
        $levelPage = trim((string) ($user->profile?->userLevel?->page ?? ''));
        if ($levelPage !== '') {
            return (str_starts_with($levelPage, '/') || str_starts_with($levelPage, 'http'))
                ? $levelPage
                : '/' . $levelPage;
        }

        $levelSlug = strtolower(trim((string) ($user->profile?->userLevel?->user_level_slug ?? '')));
        if ($levelSlug !== '') {
            return match ($levelSlug) {
                'superadmin', 'super-admin', 'direktur' => '/super/dashboard',
                'gate' => '/gate/dashboard',
                'tally' => '/tally/dashboard',
                'manager', 'supervisor' => '/manager/dashboard',
                'customer' => '/customer/dashboard',
                default => '/admin/dashboard',
            };
        }

        if ($user->hasRole('super-admin')) {
            return '/super/dashboard';
        }
        if ($user->hasRole('gate')) {
            return '/gate/dashboard';
        }
        if ($user->hasRole('tally')) {
            return '/tally/dashboard';
        }
        if ($user->hasRole('manager')) {
            return '/manager/dashboard';
        }
        if ($user->hasRole('admin') || $user->hasRole('staff')) {
            return '/admin/dashboard';
        }

        return '/super/dashboard';
    }

    // Redirect root (/) untuk user yang sudah login ke dashboard masing-masing
    public function redirectToDashboard(Request $request)
    {
        return redirect(self::resolveDashboardPath(Auth::user()));
    }

    // Logika pengalihan (Redirect) berdasarkan user_level (user_profile.user_level_id), Role Spatie & FK tabel customer
    protected function authenticated(Request $request, $user)
    {
        $targetPath = self::resolveDashboardPath($user);
        $request->session()->forget('url.intended');

        return redirect($targetPath);
    }

    // Endpoint ringan untuk memeriksa status sesi login (mencegah bfcache/back-button setelah logout)
    public function sessionStatus(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user && in_array(strtolower((string) ($user->status ?? 'active')), ['banned', 'inactive'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
        }

        $isAuthenticated = Auth::check();

        $response = response()->json([
            'authenticated' => $isAuthenticated,
            'user_id' => $isAuthenticated ? Auth::id() : null,
        ]);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');

        if (!$isAuthenticated) {
            $response->headers->setCookie(Cookie::forget(\App\Http\Middleware\PreventBackHistory::AUTH_MARKER_COOKIE, '/'));
        }

        return $response;
    }

    // Dashboard handler untuk rute dinamis berdasarkan user_level.page
    public function levelDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $allowedPath = self::resolveDashboardPath($user);
        $currentPath = rtrim($request->getPathInfo(), '/') ?: '/';
        $normalizedAllowed = rtrim($allowedPath, '/') ?: '/';

        if (!$user->hasRole('super-admin') && $normalizedAllowed !== $currentPath) {
            return redirect($allowedPath);
        }

        return app(SuperController::class)->index($request);
    }

    // Menampilkan halaman form forgot / reset password dengan password lama
    public function showForgotPasswordForm()
    {
        return Inertia::render('Auth/ForgotPassword', [
            'title' => 'Cipta Sinergi Sejahtera - Reset Password',
        ]);
    }

    // Step 1: Cek email terdaftar & status akun
    public function checkForgotEmail(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:50'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => $validator->errors()->first('email'),
            ], 422);
        }

        try {
            $user = User::where('email', trim($request->email))->first();

            if (!$user) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Email tidak terdaftar di sistem.',
                ], 422);
            }

            if ($user->status === 'banned') {
                return response()->json([
                    'valid' => false,
                    'message' => 'Akun Anda telah diblokir (Banned) dan tidak dapat melakukan reset password.',
                ], 422);
            }

            if ($user->status === 'inactive') {
                return response()->json([
                    'valid' => false,
                    'message' => 'Akun Anda sedang nonaktif (Inactive). Hubungi administrator untuk mengaktifkannya.',
                ], 422);
            }

            return response()->json([
                'valid' => true,
                'message' => 'Email ditemukan. Silakan masukkan password lama Anda.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Gagal terhubung ke database. Pastikan database aktif atau hubungi administrator.',
            ], 500);
        }
    }

    // Step 2: Cek kecocokan password lama
    public function checkForgotOldPassword(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:50'],
            'old_password' => ['required', 'string', 'max:50'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'old_password.required' => 'Password lama wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            $user = User::where('email', trim($request->email))->first();

            if (!$user || !Hash::check($request->old_password, $user->password)) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Password lama yang Anda masukkan tidak sesuai.',
                ], 422);
            }

            return response()->json([
                'valid' => true,
                'message' => 'Password lama sesuai. Silakan buat password baru Anda.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Gagal terhubung ke database. Pastikan database aktif atau hubungi administrator.',
            ], 500);
        }
    }

    // Memproses reset password menggunakan verifikasi password lama
    public function resetPasswordWithOldPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:50'],
            'old_password' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:50', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'old_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        try {
            $user = User::where('email', trim($request->email))->first();

            if (!$user || !Hash::check($request->old_password, $user->password)) {
                return back()->withErrors([
                    'old_password' => 'Email atau password lama yang Anda masukkan tidak sesuai.',
                ])->onlyInput('email');
            }

            if ($user->status === 'banned') {
                return back()->withErrors([
                    'email' => 'Akun Anda telah diblokir (Banned) dan tidak dapat melakukan reset password.',
                ])->onlyInput('email');
            }

            if ($user->status === 'inactive') {
                return back()->withErrors([
                    'email' => 'Akun Anda sedang nonaktif (Inactive). Hubungi administrator untuk mengaktifkannya.',
                ])->onlyInput('email');
            }

            if (Hash::check($request->password, $user->password)) {
                return back()->withErrors([
                    'password' => 'Password baru tidak boleh sama dengan password lama.',
                ])->onlyInput('email');
            }

            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login menggunakan password baru Anda.');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Gagal terhubung ke database. Pastikan database aktif atau hubungi administrator.',
            ])->onlyInput('email');
        }
    }

    // Proses Logout
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            try {
                UserLog::record(
                    $user->user_id,
                    'logout',
                    "User {$user->name} ({$user->email}) logout dari sistem."
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('UserLog record failed on logout: ' . $e->getMessage());
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Inertia::clearHistory();

        $forgetCookie = Cookie::forget(\App\Http\Middleware\PreventBackHistory::AUTH_MARKER_COOKIE, '/');

        if ($request->expectsJson()) {
            return response()->json([
                'logged_out' => true,
                'redirect' => route('login'),
            ])->withCookie($forgetCookie);
        }

        return redirect()->route('login')->withCookie($forgetCookie);
    }
}
