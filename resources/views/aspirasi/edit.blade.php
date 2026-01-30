@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Aspirasi</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Aspirasi</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('aspirasi.update', $aspirasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ $aspirasi->id_kategori == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ $aspirasi->lokasi }}" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="4" required>{{ $aspirasi->keterangan }}</textarea>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" {{ $aspirasi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diproses" {{ $aspirasi->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="feedback">Feedback Admin</label>
                    <textarea name="feedback" class="form-control" rows="4" placeholder="Masukkan feedback untuk aspirasi ini">{{ $aspirasi->feedback }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Aspirasi</button>
                <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</div>
@endsection