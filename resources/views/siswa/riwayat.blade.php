@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Aspirasi</h1>
        <a href="{{ route('siswa.aspirasi.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Buat Aspirasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Riwayat Aspirasi Anda</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                        @forelse($inputAspirasis as $index => $aspirasi)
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
                                @elseif($statusDisplay == 'Selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-secondary">{{ $statusDisplay ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('siswa.aspirasi.show', $aspirasi) }}" class="btn btn-info btn-sm btn-view-aspirasi" data-id="{{ $aspirasi->id_pelaporan }}"><i class="fas fa-eye"></i> Lihat</a>
                                @if($statusDisplay != 'Selesai')
                                    <a href="{{ route('siswa.aspirasi.edit', $aspirasi) }}" class="btn btn-warning btn-sm btn-edit-aspirasi" data-id="{{ $aspirasi->id_pelaporan }}"><i class="fas fa-edit"></i> Edit</a>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled title="Tidak bisa diedit, aspirasi sudah selesai"><i class="fas fa-edit"></i> Edit</button>
                                @endif
                                @if($statusDisplay != 'Selesai')
                                    <form action="{{ route('siswa.aspirasi.destroy', $aspirasi) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7">Belum ada aspirasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Modal untuk menampilkan detail aspirasi -->
    <div class="modal fade" id="aspirasiModal" tabindex="-1" role="dialog" aria-labelledby="aspirasiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="aspirasiModalLabel">Detail Aspirasi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- konten diisi lewat AJAX -->
            <div id="aspirasiModalContent" class="p-2">Memuat...</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal untuk menampilkan form edit aspirasi -->
    <div class="modal fade" id="editAspirasiModal" tabindex="-1" role="dialog" aria-labelledby="editAspirasiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editAspirasiModalLabel">Edit Aspirasi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- konten form diisi lewat AJAX -->
            <div id="editAspirasiModalContent" class="p-2">Memuat...</div>
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Handler untuk tombol Lihat
        document.querySelectorAll('.btn-view-aspirasi').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var url = this.getAttribute('href');
                var modalContent = document.getElementById('aspirasiModalContent');
                modalContent.innerHTML = 'Memuat...';
                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(response) { return response.text(); })
                .then(function(html) {
                    modalContent.innerHTML = html;
                    $('#aspirasiModal').modal('show');
                })
                .catch(function() {
                    modalContent.innerHTML = '<p class="text-danger">Gagal memuat data. Coba lagi.</p>';
                    $('#aspirasiModal').modal('show');
                });
            });
        });

        // Handler untuk tombol Edit
        document.querySelectorAll('.btn-edit-aspirasi').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var url = this.getAttribute('href');
                var modalContent = document.getElementById('editAspirasiModalContent');
                modalContent.innerHTML = 'Memuat...';
                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(response) { return response.text(); })
                .then(function(html) {
                    modalContent.innerHTML = html;
                    $('#editAspirasiModal').modal('show');
                })
                .catch(function() {
                    modalContent.innerHTML = '<p class="text-danger">Gagal memuat data. Coba lagi.</p>';
                    $('#editAspirasiModal').modal('show');
                });
            });
        });
    });
    </script>
    @endpush
</div>
@endsection
