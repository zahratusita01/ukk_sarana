<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Check siswa role dari session
        if ($role === 'siswa') {
            if (session('siswa_nis')) {
                \Log::info('RoleMiddleware - Siswa session found', ['nis' => session('siswa_nis')]);
                return $next($request);
            } else {
                // Siswa tidak login
                return redirect('/login');
            }
        }

        // Check admin role dari auth
        if ($role === 'admin') {
            if (!auth()->check()) {
                return redirect('/login');
            }

            if (auth()->user()->role === 'admin') {
                \Log::info('RoleMiddleware - Admin authenticated');
                return $next($request);
            }
        }

        // Role tidak sesuai
        if (session('siswa_nis')) {
            return redirect()->route('siswa.dashboard');
        } elseif (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/login');
    }
}
