<div class="container-fluid">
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
            <p><strong>Tanggal Dibuat:</strong> {{ $aspirasi->created_at->format('d/m/Y') }}</p>
            <p><strong>Terakhir Update:</strong> {{ $aspirasi->updated_at->format('d/m/Y') }}</p>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            <p><strong>Feedback Admin:</strong></p>
            <p>{{ $aspirasi->feedback ?? 'Belum ada feedback' }}</p>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            <p><strong>Gambar:</strong></p>
            @if($aspirasi->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($aspirasi->gambar))
                <a href="{{ asset('storage/' . $aspirasi->gambar) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/' . $aspirasi->gambar) }}" alt="Gambar Aspirasi" class="img-fluid rounded img-thumbnail" style="max-width:100%; height:auto; cursor:pointer;">
                </a>
            @else
                <p>Tidak ada gambar.</p>
            @endif
        </div>
    </div>
</div>