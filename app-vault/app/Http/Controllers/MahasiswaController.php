<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kata kunci dari GET ?search=
        $search = $request->query('search');



        $mahasiswa = Mahasiswa::with('jurusan')
            ->when($search, function ($query, $search) {
                $query->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString(); // agar ?search= terbawa saat pindah halaman

        return view('mahasiswa.index', [
            'judul' => 'Data Mahasiswa',
            'mahasiswa' => $mahasiswa,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('mahasiswa.create', [
            'judul' => 'Tambah Mahasiswa',
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'jurusan_id' => 'required|exists:jurusan,id',
            'angkatan' => 'required|integer|digits:4|min:2000|max:2026',
            'semester' => 'required|integer|min:1|max:8',
            'alamat' => 'nullable|string',
        ], [
            'nim.unique' => 'NIM sudah terdaftar, gunakan NIM lain.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('jurusan');

        return view('mahasiswa.show', [
            'judul' => 'Detail Mahasiswa',
            'mahasiswa' => $mahasiswa,
        ]);
    }
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', [
            'judul' => 'Ubah Mahasiswa',
            'mahasiswa' => $mahasiswa->load('jurusan'),
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:100',
            'jurusan_id' => 'required|exists:jurusan,id',
            'angkatan' => 'required|integer|digits:4|min:2000|max:2026',
            'semester' => 'required|integer|min:1|max:8',
            'alamat' => 'nullable|string',
        ], [
            'nim.unique' => 'NIM sudah dipakai mahasiswa lain.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $nama = $mahasiswa->nama;
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', "Data mahasiswa {$nama} berhasil dihapus.");
    }
}
