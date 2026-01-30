@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Input Aspirasi</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Pengaduan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data" id="pengaduanForm">
                @csrf
                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" id="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="aspek">Aspek</label>
                    <select name="aspek" class="form-control @error('aspek') is-invalid @enderror" id="aspek">
                        <option value="">Pilih Aspek</option>
                    </select>
                    @error('aspek')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="Masukkan lokasi pengaduan">
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="deskripsi">Keterangan</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="gambar">Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control-file @error('gambar') is-invalid @enderror" accept="image/*">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="tanggal_pengaduan">Tanggal Pengaduan</label>
                    <input type="date" name="tanggal_pengaduan" class="form-control @error('tanggal_pengaduan') is-invalid @enderror" value="{{ old('tanggal_pengaduan', date('Y-m-d')) }}" required>
                    @error('tanggal_pengaduan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary" id="submitBtn">Kirim Pengaduan</button>
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('pengaduanForm');
    const submitBtn = document.getElementById('submitBtn');
    const kategoriSelect = document.getElementById('kategori_id');
    const aspekSelect = document.getElementById('aspek');
    const deskripsiTextarea = document.getElementById('deskripsi');
    const tanggalInput = document.getElementById('tanggal_pengaduan');

    const aspekOptions = {
        'Sarana': [
            'Komputer Rusak',
            'Lampu Rusak',
            'Meja Rusak',
            'AC Rusak',
            'Proyektor Rusak',
            'Kursi Rusak',
            'Printer Rusak',
            'Lainnya'
        ],
        'Prasarana': [
            'Tembok Retak',
            'Atap Bocor',
            'Lantai Rusak',
            'Pintu Rusak',
            'Jendela Rusak',
            'Plafon Rusak',
            'Instalasi Listrik Rusak',
            'Lainnya'
        ]
    };

    function updateAspekOptions() {
        const selectedKategori = kategoriSelect.options[kategoriSelect.selectedIndex].text;
        console.log('Selected kategori:', selectedKategori);
        aspekSelect.innerHTML = '<option value="">Pilih Aspek</option>';
        if (aspekOptions[selectedKategori]) {
            aspekOptions[selectedKategori].forEach(function(aspek) {
                const option = document.createElement('option');
                option.value = aspek;
                option.text = aspek;
                aspekSelect.appendChild(option);
            });
            // Auto select first option
            if (aspekOptions[selectedKategori].length > 0) {
                aspekSelect.value = aspekOptions[selectedKategori][0];
                console.log('Auto selected aspek:', aspekSelect.value);
            }
            console.log('Aspek options updated for', selectedKategori);
        } else {
            console.log('No aspek options for', selectedKategori);
        }
    }

    function checkFormValidity() {
        const kategoriValid = kategoriSelect.value !== '';
        const aspekValid = !kategoriValid || aspekSelect.value !== ''; // Aspek required only if kategori selected
        const deskripsiValid = deskripsiTextarea.value.trim() !== '';
        const tanggalValid = tanggalInput.value !== '';
        const isValid = kategoriValid && aspekValid && deskripsiValid && tanggalValid;
        submitBtn.disabled = !isValid;
        console.log('Form validity:', { kategoriValid, aspekValid, deskripsiValid, tanggalValid, isValid });
    }

    kategoriSelect.addEventListener('change', function() {
        updateAspekOptions();
        checkFormValidity();
    });
    aspekSelect.addEventListener('change', checkFormValidity);
    deskripsiTextarea.addEventListener('input', checkFormValidity);
    tanggalInput.addEventListener('input', checkFormValidity);

    // Initial check
    checkFormValidity();
});
</script>