<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    // POIN 5: Aturan Akses Index
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            // Admin: dapat melihat semua lamaran
            $lamarans = Lamaran::with(['user', 'lowongan'])->get();
        } else {
            // Pelamar: hanya dapat melihat lamaran miliknya sendiri
            $lamarans = Lamaran::with(['user', 'lowongan'])->where('user_id', auth()->id())->get();
        }
        return view('lamaran.index', compact('lamarans'));
    }

    public function create()
    {
        // POIN 3: Dropdown lowongan pekerjaan
        $lowongans = Lowongan::all();
        return view('lamaran.create', compact('lowongans'));
    }

    public function store(Request $request)
    {
        // KETENTUAN: Validasi file wajib (format: pdf/doc/docx)
        $request->validate([
            'lowongan_id' => 'required',
            'deskripsi_lamaran' => 'required',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // POIN 4: File disimpan ke storage/app/public
        $path = $request->file('cv_file')->store('cv_files', 'public');

        Lamaran::create([
            'user_id' => auth()->id(),
            'lowongan_id' => $request->lowongan_id,
            'deskripsi_lamaran' => $request->deskripsi_lamaran,
            'cv_file' => $path,
        ]);

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil dikirim!');
    }

    // POIN 5: Pelamar dapat mengedit lamaran miliknya sendiri
    public function edit(Lamaran $lamaran)
    {
        if ($lamaran->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
        $lowongans = Lowongan::all();
        return view('lamaran.edit', compact('lamaran', 'lowongans'));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        if ($lamaran->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'lowongan_id' => 'required',
            'deskripsi_lamaran' => 'required',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $data = $request->only(['lowongan_id', 'deskripsi_lamaran']);

        if ($request->hasFile('cv_file')) {
            if ($lamaran->cv_file) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }
            $data['cv_file'] = $request->file('cv_file')->store('cv_files', 'public');
        }

        $lamaran->update($data);
        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil diperbarui!');
    }

    // POIN 5: Admin dapat menghapus semua lamaran
    public function destroy(Lamaran $lamaran)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        if ($lamaran->cv_file) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }
        
        $lamaran->delete();
        return redirect()->back()->with('success', 'Lamaran berhasil dihapus oleh Admin!');
    }
}