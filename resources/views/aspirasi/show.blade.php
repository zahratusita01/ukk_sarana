@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Detail Aspirasi</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Aspirasi</h6>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID Pelaporan:</strong> {{ $aspirasi->id_pelaporan }}</p>
                            <p><strong>Nama Siswa:</strong> {{ $aspirasi->siswa->nama ?? 'N/A' }}</p>
                            <p><strong>NIS:</strong> {{ $aspirasi->nis }}</p>
                            <p><strong>Kategori:</strong> {{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</p>
                            <p><strong>Lokasi:</strong> {{ $aspirasi->lokasi }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Keterangan:</strong></p>
                            <p>{{ $aspirasi->ket }}</p>
                            <p><strong>Status:</strong>
                                @php
                                    $statusDisplay = $aspirasi->status;
                                    if ($aspirasi->status == 'Aktif') {
                                        $statusDisplay = 'Menunggu';
                                    }
                                @endphp

                                @if($statusDisplay == 'Menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($statusDisplay == 'Proses')
                                    <span class="badge badge-info">Proses</span>
                                @elseif($statusDisplay == 'Selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-secondary">{{ $statusDisplay ?? 'Belum diproses' }}</span>
                                @endif
                            </p>
                            <p><strong>Tanggal Dibuat:</strong> {{ $aspirasi->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Terakhir Update:</strong> {{ $aspirasi->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <p><strong>Feedback Admin:</strong></p>
                            <p>{{ $aspirasi->feedback ?? 'Belum ada feedback' }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p><strong>Gambar:</strong></p>
                            @if($aspirasi->gambar)
                                <img src="{{ asset('storage/' . $aspirasi->gambar) }}" alt="Gambar Aspirasi" class="img-fluid rounded" style="max-width:100%; height:auto;">
                            @else
                                <p>Tidak ada gambar.</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @if(auth()->user()->role == 'admin')
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Update Status Aspirasi</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('aspirasi.updateStatus', $aspirasi) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Menunggu" {{ ($aspirasi->status == 'Aktif' || $aspirasi->status == 'Menunggu') ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Proses" {{ $aspirasi->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ $aspirasi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="feedback">Feedback (Opsional)</label>
                                <textarea name="feedback" class="form-control" rows="4" placeholder="Masukkan feedback...">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection