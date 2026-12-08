@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<h3>{{ $judul }}</h3>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="d-flex" role="search">

            <input type="text" name="search" value="{{ $search }}"
                class="form-control me-2" placeholder="Cari NIM atau nama...">

            <button type="submit" class="btn btn-primary">Cari</button>

            @if ($search)
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary ms-2">Reset</a>
            @endif

        </form>
    </div>

    <div class="col-md-6 text-end">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">+ Tambah Mahasiswa</a>
    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Semester</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($mahasiswa as $mhs)
        <tr>
            <td>{{ $loop->iteration + ($mahasiswa->currentPage() - 1) * $mahasiswa->perPage() }}</td>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->jurusan->nama_jurusan }}</td>
            <td>{{ $mhs->angkatan }}</td>
            <td>{{ $mhs->semester }}</td>
            <td>
                <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                class="d-inline" onsubmit="return confirm('Hapus {{ $mhs->nama }}?')">
                 @csrf
                 @method('DELETE')
                 <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                 </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data mahasiswa.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $mahasiswa->links('pagination::simple-bootstrap-5') }}

@endsection