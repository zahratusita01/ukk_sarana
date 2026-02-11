@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Aspirasi</h1>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter"></i> Filter</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('aspirasi.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-2">
                        <label for="siswa_id">Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-control">
                            <option value="">Semua Siswa</option>
                            @foreach($aspirasis->pluck('siswa')->unique('nis') as $siswa)
                                <option value="{{ $siswa->nis }}" {{ request('siswa_id') == $siswa->nis ? 'selected' : '' }}>
                                    {{ $siswa->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="kategori_id">Kategori</label>
                        <select name="kategori_id" id="kategori_id" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id_kategori }}" {{ request('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>
                                    {{ $kategori->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2 align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary btn-sm flex-grow-1">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Count Results -->
    <div class="alert alert-info mb-3" role="alert">
        Menampilkan <strong>{{ count($aspirasis) }}</strong> pengaduan
    </div>

    <!-- Daftar Pengaduan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list"></i> Daftar Pengaduan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $index => $aspirasi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $aspirasi->siswa->nama ?? 'N/A' }}</td>
                            <td>{{ $aspirasi->ket }}</td>
                            <td>
                                <span class="badge badge-info">{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</span>
                            </td>
                            <td>{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                            <td>
                                @php $statusDisplay = $aspirasi->status; if($aspirasi->status == 'Aktif') $statusDisplay = 'Menunggu'; @endphp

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
                                <a href="{{ route('aspirasi.show', $aspirasi) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center">Belum ada aspirasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection