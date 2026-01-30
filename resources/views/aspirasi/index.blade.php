@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Aspirasi</h1>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Aspirasi</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('aspirasi.index') }}">
                <div class="row">
                    <div class="col-md-6">
                        <label for="kategori_id">Kategori</label>
                        <select name="kategori_id" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id_kategori }}" {{ request('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>{{ $kategori->ket_kategori }}</option>
                                @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Aspirasi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $index => $aspirasi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $aspirasi->siswa->nama ?? 'N/A' }}</td>
                            <td>{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</td>
                            <td>{{ $aspirasi->lokasi }}</td>
                            <td>{{ $aspirasi->ket }}</td>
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
                            <td>{{ $aspirasi->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('aspirasi.show', $aspirasi) }}" class="btn btn-info btn-sm">Lihat</a>
                              
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8">Belum ada aspirasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection