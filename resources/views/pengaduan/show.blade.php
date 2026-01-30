@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Detail Pengaduan</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pengaduan</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Siswa:</strong> {{ $pengaduan->siswa->nama }} ({{ $pengaduan->siswa->nis }})</p>
                    <p><strong>Kategori:</strong> {{ $pengaduan->kategori->nama }}</p>
                    <p><strong>Aspek:</strong> {{ $pengaduan->aspek ?? 'N/A' }}</p>
                    <p><strong>Status:</strong>
                        @if($pengaduan->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($pengaduan->status == 'diproses')
                            <span class="badge badge-info">Diproses</span>
                        @else
                            <span class="badge badge-success">Selesai</span>
                        @endif
                    </p>
                    <p><strong>Tanggal Pengaduan:</strong> {{ $pengaduan->tanggal_pengaduan }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Deskripsi:</strong></p>
                    <p>{{ $pengaduan->deskripsi }}</p>
                </div>
            </div>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if(auth()->user()->role == 'admin')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Update Status Perbaikan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('pengaduan.updateStatus', $pengaduan) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="status">Status Perbaikan</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Timeline Status</h6>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item">
                    <strong>Pengaduan Dibuat</strong> - {{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->format('d-m-Y H:i') }} - Status: <span class="badge badge-warning">Menunggu</span>
                </li>
                @if($pengaduan->status == 'diproses' || $pengaduan->status == 'selesai')
                <li class="list-group-item">
                    <strong>Status Diubah ke Proses</strong> - {{ $pengaduan->updated_at->format('d-m-Y H:i') }} - Status: <span class="badge badge-info">Proses</span>
                </li>
                @endif
                @if($pengaduan->status == 'selesai')
                <li class="list-group-item">
                    <strong>Status Diubah ke Selesai</strong> - {{ $pengaduan->updated_at->format('d-m-Y H:i') }} - Status: <span class="badge badge-success">Selesai</span>
                </li>
                @endif
            </ul>
        </div>
    </div>
    @endif

</div>
@endsection