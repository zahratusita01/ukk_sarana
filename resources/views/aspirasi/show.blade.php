@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">
                    <i class="fas fa-file-alt"></i> Detail Pengaduan
                </h2>
                <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <hr>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Left Column - Informasi Pengaduan -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Informasi Pengaduan
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-tag"></i> Kategori</label>
                        <div>
                            <span class="badge badge-info p-2">{{ $aspirasi->kategori->nama ?? $aspirasi->kategori->ket_kategori ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Tanggal Dibuat -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-calendar-alt"></i> Tanggal Dibuat</label>
                        <div>
                            <span class="font-weight-bold">{{ $aspirasi->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>

                    <!-- Pelapor -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-user"></i> Pelapor</label>
                        <div>
                            <p class="mb-1">
                                <strong>Nama:</strong> {{ $aspirasi->siswa->nama ?? $aspirasi->user->name ?? 'N/A' }}
                            </p>
                            <p class="mb-0">
                                <strong>NIS:</strong> {{ $aspirasi->siswa->nis ?? $aspirasi->nis ?? 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <!-- Status Saat Ini -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-flag"></i> Status Saat Ini</label>
                        <div>
                            @php
                                $status = $aspirasi->status;
                                if ($status == 'Aktif') {
                                    $status = 'Menunggu';
                                }
                            @endphp
                            @if($status === 'Selesai')
                                <span class="badge badge-success p-2">
                                    <i class="fas fa-check-circle"></i> Selesai
                                </span>
                            @elseif($status === 'Proses' || $status === 'Diproses')
                                <span class="badge badge-warning p-2">
                                    <i class="fas fa-clock"></i> Diproses
                                </span>
                            @else
                                <span class="badge badge-secondary p-2">
                                    <i class="fas fa-hourglass-start"></i> {{ $status ?? 'Pending' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-map-marker-alt"></i> Lokasi</label>
                        <div>
                            <span class="font-weight-bold">{{ $aspirasi->lokasi ?? 'Tidak ada informasi lokasi' }}</span>
                        </div>
                    </div>

                    <!-- Isi Pengaduan -->
                    <div class="mb-4">
                        <label class="text-muted small"><i class="fas fa-pencil-alt"></i> Isi Pengaduan</label>
                        <div class="p-3 bg-light border-left border-primary">
                            {{ $aspirasi->ket ?? $aspirasi->isi ?? 'Tidak ada isi pengaduan' }}
                        </div>
                    </div>

                    <!-- Gambar/Bukti -->
                    @if($aspirasi->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($aspirasi->gambar))
                        <div class="mb-4">
                            <label class="text-muted small"><i class="fas fa-image"></i> Gambar/Bukti</label>
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $aspirasi->gambar) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $aspirasi->gambar) }}" alt="Bukti Pengaduan" class="img-fluid rounded" style="max-width: 100%; cursor: pointer;">
                                </a>
                                <p class="mt-2"><small class="text-muted">Klik gambar untuk melihat ukuran penuh</small></p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Respons Pengaduan -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-reply"></i> Respons Pengaduan
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $status = $aspirasi->status;
                        if ($status == 'Aktif') {
                            $status = 'Menunggu';
                        }
                    @endphp
                    <!-- If Status is Selesai -->
                    @if($status === 'Selesai')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> Pengaduan ini telah selesai ditangani
                        </div>

                        @if($aspirasi->feedback)
                            <div class="p-3 rounded" style="background-color: #d4edda; border-left: 4px solid #28a745;">
                                <h6 class="mb-2">
                                    <i class="fas fa-comment-dots"></i> Feedback:
                                </h6>
                                <p class="mb-0">{{ $aspirasi->feedback }}</p>
                            </div>
                        @endif
                    @else
                        <!-- If user is admin, show form -->
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <form action="{{ route('aspirasi.updateStatus', $aspirasi) }}" method="POST">
                                @csrf
                                

                                <!-- Status Dropdown -->
                                <div class="form-group mb-3">
                                    <label for="status" class="font-weight-bold">
                                        <i class="fas fa-list"></i> Ubah Status
                                    </label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Menunggu" {{ ($status == 'Aktif' || $status == 'Menunggu') ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Proses" {{ $status == 'Proses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Feedback Textarea -->
                                <div class="form-group mb-3">
                                    <label for="feedback" class="font-weight-bold">
                                        <i class="fas fa-pen"></i> Feedback/Catatan
                                    </label>
                                    <textarea class="form-control @error('feedback') is-invalid @enderror" id="feedback" name="feedback" rows="5" placeholder="Masukkan feedback untuk pengaduan...">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                                    @error('feedback')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        @else
                            <!-- Read-only version for non-admin users -->
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Menunggu respons dari admin
                            </div>

                            @if($aspirasi->feedback)
                                <div class="p-3 rounded bg-light border">
                                    <h6 class="mb-2">
                                        <i class="fas fa-comment-dots"></i> Feedback:
                                    </h6>
                                    <p class="mb-0">{{ $aspirasi->feedback }}</p>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .badge {
        font-size: 0.85rem;
    }

    .card {
        border: none;
        border-radius: 8px;
    }

    .card-header {
        border-radius: 8px 8px 0 0;
    }

    .border-left {
        border-left-width: 4px !important;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }

    label {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .text-muted.small {
        font-size: 0.875rem;
    }
</style>
@endsection
