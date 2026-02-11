@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Aspirasi</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-pen-alt"></i> Form Aspirasi</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.aspirasi.store') }}" method="POST" enctype="multipart/form-data" id="aspirasiForm">
                @csrf
                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select name="id_kategori" class="form-control @error('id_kategori') is-invalid @enderror" id="id_kategori" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>{{ $kategori->ket_kategori }}</option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="Masukkan lokasi aspirasi" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ket">Keterangan</label>
                    <textarea name="ket" class="form-control @error('ket') is-invalid @enderror" rows="4" placeholder="Jelaskan aspirasi Anda" required>{{ old('ket') }}</textarea>
                    @error('ket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="gambar">Upload Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control-file @error('gambar') is-invalid @enderror" accept="image/*">
                    <small class="form-text text-muted">Upload gambar terkait aspirasi (max 2MB, format: jpg, png, jpeg)</small>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary" id="submitBtn">Kirim Aspirasi</button>
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('aspirasiForm');
    const submitBtn = document.getElementById('submitBtn');
    const kategoriSelect = document.getElementById('id_kategori');
    const lokasiInput = document.querySelector('input[name="lokasi"]');
    const keteranganTextarea = document.querySelector('textarea[name="ket"]');

    function checkFormValidity() {
        const kategoriValid = kategoriSelect.value !== '';
        const lokasiValid = lokasiInput.value.trim() !== '';
        const keteranganValid = keteranganTextarea.value.trim() !== '';
        const isValid = kategoriValid && lokasiValid && keteranganValid;
        submitBtn.disabled = !isValid;
    }

    kategoriSelect.addEventListener('change', checkFormValidity);
    lokasiInput.addEventListener('input', checkFormValidity);
    keteranganTextarea.addEventListener('input', checkFormValidity);

    // Initial check
    checkFormValidity();
});
</script>