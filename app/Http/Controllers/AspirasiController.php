<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Siswa;
use App\Models\Kategori;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = InputAspirasi::with('kategori', 'siswa');

        // Filter by siswa
        if ($request->has('siswa_id') && $request->siswa_id) {
            $query->where('nis', $request->siswa_id);
        }

        // Filter by kategori
        if ($request->has('kategori_id') && $request->kategori_id) {
            $query->where('id_kategori', $request->kategori_id);
        }

        // Filter by tanggal (exact date)
        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Filter by bulan (month and year)
        if ($request->has('bulan') && $request->bulan) {
            $query->whereMonth('created_at', $request->bulan);
            $query->whereYear('created_at', now()->year);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $aspirasis = $query->get();
        $kategoris = Kategori::all();

        return view('aspirasi.index', compact('aspirasis', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        $nis = session('siswa_nis');
        $pendingAspirasis = collect();
        if ($nis) {
            // Ambil aspirasi yang belum selesai (Aktif/Proses)
            $pendingAspirasis = InputAspirasi::where('nis', $nis)
                ->whereIn('status', ['Aktif', 'Proses'])
                ->with('kategori')
                ->get();
        }

        return view('siswa.aspirasi_create', compact('kategoris', 'pendingAspirasis'));
    }

    // Tampilkan halaman tambah aspirasi (form saja)
    public function tambah()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi_tambah', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'lokasi' => 'required|string|max:50',
            'ket' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $nis = session('siswa_nis');
        if (!$nis) {
            return back()->withErrors(['error' => 'Silakan login terlebih dahulu']);
        }

        $data = [
            'nis' => $nis,
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
        ];

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('aspirasi', 'public');
            $data['gambar'] = $path; // save path like 'aspirasi/xxx.jpg'
        }

        InputAspirasi::create($data);

        return redirect()->route('siswa.aspirasi.create')->with('success', 'Aspirasi berhasil dikirim');
    }

    public function show(InputAspirasi $aspirasi)
    {
        // If request is AJAX, return the partial HTML to be shown inside a modal
        if (request()->ajax()) {
            return view('aspirasi.partials.show_content', compact('aspirasi'))->render();
        }

        return view('aspirasi.show', compact('aspirasi'));
    }

    public function edit(InputAspirasi $aspirasi)
    {
        $kategoris = Kategori::all();
        
        // If request is AJAX, return the partial HTML to be shown inside a modal
        if (request()->ajax()) {
            return view('aspirasi.partials.edit_content', compact('aspirasi', 'kategoris'))->render();
        }
        
        return view('aspirasi.edit', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, InputAspirasi $aspirasi)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'lokasi' => 'required|string|max:50',
            'ket' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['id_kategori', 'lokasi', 'ket']);

        if ($request->hasFile('gambar')) {
            // remove old file if exists
            if ($aspirasi->gambar) {
                Storage::disk('public')->delete($aspirasi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('aspirasi', 'public');
        }

        $aspirasi->update($data);

        // If request is AJAX, return JSON
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Aspirasi berhasil diupdate']);
        }

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diupdate');
    }

    public function updateStatus(Request $request, InputAspirasi $aspirasi)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string|max:255',
        ]);

        // Map display value 'Menunggu' to DB value 'Aktif' (legacy enum)
        $status = $request->status === 'Menunggu' ? 'Aktif' : $request->status;

        $aspirasi->update([
            'status' => $status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('aspirasi.index')->with('success', 'Status aspirasi berhasil diupdate');
    }

    public function destroy(InputAspirasi $aspirasi)
    {
        // Check if this is a siswa deleting their own aspiration
        $siswa_nis = session('siswa_nis');
        $is_siswa_own = $siswa_nis && $aspirasi->nis == $siswa_nis;
        
        // Delete associated image file if exists
        if ($aspirasi->gambar) {
            Storage::disk('public')->delete($aspirasi->gambar);
        }
        
        $aspirasi->delete();
        
        // If request is AJAX, return JSON
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Aspirasi berhasil dihapus']);
        }

        // Redirect to siswa input aspirasi page if deleting own aspiration, otherwise admin page
        if ($is_siswa_own) {
            return redirect()->route('siswa.aspirasi.create')->with('success', 'Aspirasi berhasil dihapus');
        }

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus');
    }

    public function riwayat()
    {
        $nis = session('siswa_nis');
        if (!$nis) {
            return redirect('/login')->withErrors('Silakan login terlebih dahulu.');
        }

        // Hanya ambil aspirasi yang sudah selesai untuk halaman riwayat
        $inputAspirasis = InputAspirasi::where('nis', $nis)
            ->where('status', 'Selesai')
            ->with('kategori')
            ->get();

        return view('siswa.riwayat', compact('inputAspirasis'));
    }
}