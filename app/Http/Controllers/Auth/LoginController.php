<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Show the application login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        $siswas = \App\Models\Siswa::orderBy('nis')->get();
        return view('auth.login', compact('siswas'));
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(\Illuminate\Http\Request $request)
    {
        // Determine login type: prefer explicit role input from JS, fallback to NIS presence
        $role = $request->input('role');
        if (!$role) {
            $role = $request->filled('nis') ? 'siswa' : 'admin';
        }
        $request->merge(['role' => $role]);

        // Custom validation based on role
        if ($request->role === 'siswa') {
            // For siswa allow login with only NIS; kelas/jurusan are optional and used for extra verification
            $request->validate([
                'nis' => 'required|integer',
                'kelas' => 'nullable|string',
                'jurusan' => 'nullable|string',
            ], [
                'nis.required' => 'NIS wajib diisi untuk siswa.',
            ]);
        } else {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ], [
                'username.required' => 'Username wajib diisi untuk admin.',
                'password.required' => 'Password wajib diisi untuk admin.',
            ]);
        }

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if ($request->role === 'siswa') {
            // Authentication for siswa
            $nis = (int) trim($request->nis);
            $kelas = trim($request->kelas);
            $jurusan = trim($request->jurusan);

            // Find siswa by NIS first
            $siswa = \App\Models\Siswa::where('nis', $nis)->first();

            \Log::info('Siswa login attempt', [
                'nis' => $nis,
                'kelas' => $kelas,
                'jurusan' => $jurusan,
                'siswa_found' => $siswa ? 'yes' : 'no'
            ]);

            if ($siswa) {
                // If kelas/jurusan provided, verify they match the record (best-effort)
                if ($kelas && trim($siswa->kelas) !== trim($kelas)) {
                    \Log::info('Siswa login failed - kelas mismatch', ['db_kelas' => $siswa->kelas, 'given' => $kelas]);
                    $this->incrementLoginAttempts($request);
                    return redirect()->back()
                        ->withInput($request->only('nis', 'kelas', 'jurusan'))
                        ->withErrors(['login' => 'Kelas tidak sesuai dengan data siswa.']);
                }
                if ($jurusan && trim($siswa->jurusan) !== trim($jurusan)) {
                    \Log::info('Siswa login failed - jurusan mismatch', ['db_jurusan' => $siswa->jurusan, 'given' => $jurusan]);
                    $this->incrementLoginAttempts($request);
                    return redirect()->back()
                        ->withInput($request->only('nis', 'kelas', 'jurusan'))
                        ->withErrors(['login' => 'Jurusan tidak sesuai dengan data siswa.']);
                }

                // All good: set session and login as siswa (no auth guard)
                session(['siswa_nis' => $siswa->nis, 'siswa_nama' => $siswa->nama, 'role' => 'siswa']);
                \Log::info('Siswa login success', ['nis' => $nis]);
                return redirect()->intended('/siswa/dashboard');
            } else {
                \Log::info('Siswa login failed - not found');
                $this->incrementLoginAttempts($request);
                return redirect()->back()
                    ->withInput($request->only('nis', 'kelas', 'jurusan'))
                    ->withErrors(['login' => 'NIS tidak ditemukan. Periksa kembali data Anda atau hubungi admin.']);
            }
        } else {
            // Standard authentication for admin
            \Log::info('Admin login attempt', ['username' => $request->username]);
            
            if ($this->attemptLogin($request)) {
                \Log::info('Admin login success');
                return $this->sendLoginResponse($request);
            } else {
                \Log::info('Admin login failed');
                $this->incrementLoginAttempts($request);
                return $this->sendFailedLoginResponse($request);
            }
        }
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(\Illuminate\Http\Request $request)
    {
        // Validation sudah dilakukan di method login()
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(\Illuminate\Http\Request $request)
    {
        return [
            'username' => $request->get('username'),
            'password' => $request->get('password'),
        ];
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected function redirectTo()
    {
        if (auth()->user()->role === 'admin') {
            return '/admin/dashboard';
        } else {
            return '/siswa/dashboard';
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
