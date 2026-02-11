<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;

class SiswaDashboardController extends Controller
{
    public function dashboard()
    {
        $nis = session('siswa_nis');
        if (!$nis) {
            return redirect('/login')->withErrors('Silakan login terlebih dahulu.');
        }

        $siswa = \App\Models\Siswa::find($nis);
        if (!$siswa) {
            return redirect('/login')->withErrors('Data siswa tidak ditemukan.');
        }

        $totalAspirasi = InputAspirasi::where('nis', $nis)->count();
        $aspirasiPending = InputAspirasi::where('nis', $nis)->whereIn('status', ['Aktif', 'Menunggu'])->count();
        $aspirasiProses = InputAspirasi::where('nis', $nis)->where('status', 'Proses')->count();
        $aspirasiSelesai = InputAspirasi::where('nis', $nis)->where('status', 'Selesai')->count();

        return view('siswa.dashboard', compact('siswa', 'totalAspirasi', 'aspirasiPending', 'aspirasiProses', 'aspirasiSelesai'));
    }
}
