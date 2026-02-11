@csrf

<div class="form-group">
    <label for="nama">Nama</label>
    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $siswa->nama ?? '') }}" required>
    @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="nis">NIS</label>
    <input type="text" name="nis" id="nis" class="form-control" value="{{ old('nis', $siswa->nis ?? '') }}" required>
    @error('nis')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="kelas">Kelas</label>
    <input type="text" name="kelas" id="kelas" class="form-control" value="{{ old('kelas', $siswa->kelas ?? '') }}" placeholder="Masukkan Kelas(contoh:12)" required>
    @error('kelas')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="jurusan">Jurusan</label>
    <select name="jurusan" id="jurusan" class="form-control" required>
        <option value="">Pilih Jurusan</option>
        <option value="RPL" {{ old('jurusan', $siswa->jurusan ?? '') == 'RPL' ? 'selected' : '' }}>RPL</option>
        <option value="DKV" {{ old('jurusan', $siswa->jurusan ?? '') == 'DKV' ? 'selected' : '' }}>DKV</option>
        <option value="TKJ" {{ old('jurusan', $siswa->jurusan ?? '') == 'TKJ' ? 'selected' : '' }}>TKJ</option>
        <option value="TKR" {{ old('jurusan', $siswa->jurusan ?? '') == 'TKR' ? 'selected' : '' }}>TKR</option>
        <option value="TSM" {{ old('jurusan', $siswa->jurusan ?? '') == 'TSM' ? 'selected' : '' }}>TSM</option>
        <option value="APT" {{ old('jurusan', $siswa->jurusan ?? '') == 'APT' ? 'selected' : '' }}>APT</option>
        <option value="APTH" {{ old('jurusan', $siswa->jurusan ?? '') == 'APTH' ? 'selected' : '' }}>APTH</option>
    </select>
    @error('jurusan')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="username">Username</label>
    <input type="text" name="username" id="username" class="form-control" value="{{ old('username', $siswa->username ?? '') }}" required>
    @error('username')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="password">Password</label>
    <input type="password" name="password" id="password" class="form-control" placeholder="Isi password untuk akun siswa" {{ isset($siswa) ? '' : 'required' }}>
    @error('password')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
