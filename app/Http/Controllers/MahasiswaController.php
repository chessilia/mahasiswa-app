<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // Tampilkan semua data mahasiswa
    public function index()
    {
        $mahasiswas = Mahasiswa::all(); // ambil semua data
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // Tampilkan form tambah data
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        // validasi data sederhana
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim',
            'jurusan' => 'required',
            'angkatan' => 'required',
            'domisili' => 'required',
        ]);

        Mahasiswa::create($request->all()); // masukkan data ke database

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
    }
}