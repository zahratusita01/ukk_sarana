<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalAspirasi = InputAspirasi::count();
        $aspirasiMenunggu = InputAspirasi::whereIn('status', ['Aktif', 'Menunggu'])->count();
        $aspirasiProses = InputAspirasi::where('status', 'Proses')->count();
        $aspirasiSelesai = InputAspirasi::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact('totalAspirasi', 'aspirasiMenunggu', 'aspirasiProses', 'aspirasiSelesai'));
    }
}