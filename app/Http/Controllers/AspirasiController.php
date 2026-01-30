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

        // Filter by kategori
        if ($request->has('kategori_id') && $request->kategori_id) {
            $query->where('id_kategori', $request->kategori_id);
        }

        $aspirasis = $query->get();
        $kategoris = Kategori::all();

        return view('aspirasi.index', compact('aspirasis', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi_create', compact('kategoris'));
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

        return redirect()->route('siswa.riwayat')->with('success', 'Aspirasi berhasil dikirim');
    }

    public function show(InputAspirasi $aspirasi)
    {
        return view('aspirasi.show', compact('aspirasi'));
    }

    public function edit(InputAspirasi $aspirasi)
    {
        $kategoris = Kategori::all();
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

        return redirect()->back()->with('success', 'Status aspirasi berhasil diupdate');
    }

    public function destroy(InputAspirasi $aspirasi)
    {
        $aspirasi->delete();
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus');
    }

    public function riwayat()
    {
        $nis = session('siswa_nis');
        if (!$nis) {
            return redirect('/login')->withErrors('Silakan login terlebih dahulu.');
        }

        $inputAspirasis = InputAspirasi::where('nis', $nis)->with('kategori')->get();
        return view('siswa.riwayat', compact('inputAspirasis'));
    }
}