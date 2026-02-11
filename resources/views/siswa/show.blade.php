@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Detail Siswa</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Siswa</h6>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">NIS</dt>
                <dd class="col-sm-9">{{ $siswa->nis }}</dd>

                <dt class="col-sm-3">Username</dt>
                <dd class="col-sm-9">{{ $siswa->username ?? '-' }}</dd>

                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $siswa->nama }}</dd>

                <dt class="col-sm-3">Kelas</dt>
                <dd class="col-sm-9">{{ $siswa->kelas }}</dd>

                <dt class="col-sm-3">Jurusan</dt>
                <dd class="col-sm-9">{{ $siswa->jurusan ?? '-' }}</dd>

                <dt class="col-sm-3">Dibuat</dt>
                <dd class="col-sm-9">{{ $siswa->created_at->format('d/m/Y') }}</dd>
            </dl>

            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

</div>
@endsection
