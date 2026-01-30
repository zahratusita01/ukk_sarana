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
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Aspirasi Anda</h6>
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
                                <a href="{{ route('aspirasi.show', $aspirasi) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Lihat</a>
                                <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <form action="{{ route('aspirasi.destroy', $aspirasi) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7">Belum ada aspirasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus"></i> Buat Aspirasi Baru</a>
            </div>
        </div>
    </div>

</div>
@endsection