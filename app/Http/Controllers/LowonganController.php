<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    /**
     * Menampilkan daftar lowongan pekerjaan (Halaman Index).
     */
    public function index()
    {
        $lowongans = Lowongan::all();
        return view('lowongan.index', compact('lowongans'));
    }

    /**
     * Menampilkan form untuk menambah lowongan baru.
     */
    public function create()
    {
        return view('lowongan.create');
    }

    /**
     * Menyimpan data lowongan baru ke database.
     */
    public function store(Request $request)
    {
        // VALIDASI LENGKAP SESUAI KETENTUAN STRUKTUR TABEL
        $request->validate([
            'posisi'        => 'required|string|max:255',
            'perusahaan'    => 'required|string|max:255',
            'lokasi_kerja'  => 'required|string|max:255',
            'deskripsi'     => 'nullable|string', // Sesuai ketentuan: nullable
            'gaji'          => 'nullable|integer', // Sesuai ketentuan: nullable & integer
        ]);

        // Menyimpan data (ID/Ide akan terisi otomatis oleh database)
        Lowongan::create($request->all());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit lowongan.
     */
    public function edit(Lowongan $lowongan)
    {
        return view('lowongan.edit', compact('lowongan'));
    }

    /**
     * Memperbarui data lowongan di database.
     */
    public function update(Request $request, Lowongan $lowongan)
    {
        // VALIDASI LENGKAP UNTUK EDIT
        $request->validate([
            'posisi'        => 'required|string|max:255',
            'perusahaan'    => 'required|string|max:255',
            'lokasi_kerja'  => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'gaji'          => 'nullable|integer',
        ]);

        $lowongan->update($request->all());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui!');
    }

    /**
     * Menghapus data lowongan dari database.
     */
    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus!');
    }
}