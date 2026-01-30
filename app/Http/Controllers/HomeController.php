<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->role === 'siswa') {
            $siswa = auth()->user()->siswa;
            if (!$siswa) {
                return redirect('/')->withErrors('Data siswa tidak ditemukan. Hubungi admin untuk melengkapi data.');
            }
            return redirect()->route('siswa.dashboard');
        } else {
            return redirect('/')->withErrors('Role tidak dikenali.');
        }
    }
}
