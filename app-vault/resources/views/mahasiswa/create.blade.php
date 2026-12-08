@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

    <h3>{{ $judul }}</h3>

    <form method="POST" action="{{ route('mahasiswa.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" value="{{ old('nim') }}"
                class="form-control @error('nim') is-invalid @enderror">

            @error('nim')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                class="form-control @error('nama') is-invalid @enderror">

            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="jurusan_id"
                class="form-control @error('jurusan_id') is-invalid @enderror">

                <option value="">-- Pilih Jurusan --</option>

                @foreach ($jurusan as $j)
                    <option value="{{ $j->id }}"
                        {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                @endforeach

            </select>

            @error('jurusan_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Angkatan</label>
                <input type="number" name="angkatan" value="{{ old('angkatan') }}"
                    class="form-control @error('angkatan') is-invalid @enderror"
                    placeholder="2022 - 2026">

                @error('angkatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" value="{{ old('semester') }}"
                    class="form-control @error('semester') is-invalid @enderror"
                    min="1" max="8">

                @error('semester')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat"
                class="form-control @error('alamat') is-invalid @enderror"
                rows="3">{{ old('alamat') }}</textarea>

            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>

    </form>

@endsection