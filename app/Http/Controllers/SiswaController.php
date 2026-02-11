<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\InputAspirasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::latest();

        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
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
            'jurusan' => 'required|string|in:RPL,DKV,TKJ,TKR,TSM,APT,APTH',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        // Create siswa record
        $siswaData = collect($data)->only(['nis','nama','kelas','jurusan','username'])->toArray();
        Siswa::create($siswaData);

        // Create corresponding user account
        User::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => 'siswa',
        ]);

        // Delete any existing InputAspirasi records for this NIS (reset)
        InputAspirasi::where('nis', $data['nis'])->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa ditambahkan dan akun dibuat.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        // Determine existing related user id to ignore on unique validation
        $existingUser = User::where('username', $siswa->username)->first();
        $ignoreId = $existingUser ? $existingUser->id : null;

        $data = $request->validate([
            'nis' => 'required|integer|unique:siswas,nis,' . $siswa->nis . ',nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'required|string|in:RPL,DKV,TKJ,TKR,TSM,APT,APTH',
            'username' => ['required','string',\Illuminate\Validation\Rule::unique('users','username')->ignore($ignoreId)],
            'password' => 'nullable|string|min:6',
        ]);

        $siswa->update(collect($data)->only(['nis','nama','kelas','jurusan','username'])->toArray());

        // Update or create user account
        $user = User::where('username', $siswa->username)->first();
        if (!$user) {
            // In case the user was not created previously, create it
            User::create([
                'username' => $data['username'],
                'password' => isset($data['password']) ? Hash::make($data['password']) : Hash::make('password'),
                'role' => 'siswa',
            ]);
        } else {
            $user->username = $data['username'];
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
        }

        return redirect()->route('siswa.index')->with('success', 'Siswa diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        // Delete all InputAspirasi records related to this siswa
        InputAspirasi::where('nis', $siswa->nis)->delete();

        // delete related user if exists
        if ($siswa->username) {
            \App\Models\User::where('username', $siswa->username)->delete();
        }
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa, akun terkait, dan aspirasi terkait dihapus.');
    }
}
