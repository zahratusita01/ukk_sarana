@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Input Aspirasi</h1>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('siswa.aspirasi.tambah') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Aspirasi</a>
    </div>

    <!-- Daftar Aspirasi (Menunggu / Proses) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Aspirasi Menunggu / Dalam Proses</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($pendingAspirasis) && $pendingAspirasis->count())
                            @foreach($pendingAspirasis as $index => $aspirasi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                                <td>{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</td>
                                <td>{{ $aspirasi->lokasi }}</td>
                                <td>{{ Str::limit($aspirasi->ket, 50) }}</td>
                                <td>
                                    @php
                                        $statusDisplay = $aspirasi->status;
                                        if ($aspirasi->status == 'Aktif') $statusDisplay = 'Menunggu';
                                    @endphp

                                    @if($statusDisplay == 'Menunggu')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($statusDisplay == 'Proses')
                                        <span class="badge badge-info">Proses</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $statusDisplay ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('siswa.aspirasi.show', $aspirasi) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Lihat</a>
                                    @if($statusDisplay != 'Selesai')
                                        <a href="{{ route('siswa.aspirasi.edit', $aspirasi) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                        <form action="{{ route('siswa.aspirasi.destroy', $aspirasi) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr><td colspan="7">Belum ada aspirasi dalam proses atau menunggu.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form moved to separate 'tambah' page -->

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