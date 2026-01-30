<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::latest();

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $siswas = $query->paginate(10);
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|integer|unique:siswas,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
        ]);

        Siswa::create($data);
        return redirect()->route('siswa.index')->with('success', 'Siswa ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => 'required|integer|unique:siswas,nis,' . $siswa->nis . ',nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
        ]);

        $siswa->update($data);
        return redirect()->route('siswa.index')->with('success', 'Siswa diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa dihapus.');
    }
}
