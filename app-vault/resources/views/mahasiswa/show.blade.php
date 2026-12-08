@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')

    <h3>{{ $judul }}</h3>

    <table class="table table-bordered">
        <tr>
            <th width="180">NIM</th>
            <td>{{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $mahasiswa->nama }}</td>
        </tr>
        <tr>
            <th>Jurusan</th>
            <td>{{ $mahasiswa->jurusan->nama_jurusan }}</td>
        </tr>
        <tr>
            <th>Angkatan</th>
            <td>{{ $mahasiswa->angkatan }}</td>
        </tr>
        <tr>
            <th>Semester</th>
            <td>{{ $mahasiswa->semester }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $mahasiswa->alamat ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>

@endsection