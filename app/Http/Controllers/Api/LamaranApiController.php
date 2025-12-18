<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LamaranApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Lamaran::with(['lowongan', 'user'])->latest();

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $data = $query->get()->map(function ($l) {
            return [
                'id' => $l->id,
                'user_id' => $l->user_id,
                'lowongan_id' => $l->lowongan_id,
                'deskripsi_lamaran' => $l->deskripsi_lamaran,
                'cv_file' => $l->cv_file,
                'cv_url' => $l->cv_url,
                'created_at' => $l->created_at,
                'lowongan' => $l->lowongan,
                'user' => [
                    'id' => $l->user->id,
                    'name' => $l->user->name,
                    'email' => $l->user->email,
                    'role' => $l->user->role,
                ],
            ];
        });

        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lowongan_id' => ['required', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('cv_file')) {
            $path = $request->file('cv_file')->store('cv', 'public');
        }

        $lamaran = Lamaran::create([
            'user_id' => $request->user()->id,
            'lowongan_id' => $validated['lowongan_id'],
            'deskripsi_lamaran' => $validated['deskripsi_lamaran'],
            'cv_file' => $path,
        ]);

        return response()->json([
            'message' => 'Created',
            'data' => [
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'lowongan_id' => $lamaran->lowongan_id,
                'deskripsi_lamaran' => $lamaran->deskripsi_lamaran,
                'cv_file' => $lamaran->cv_file,
                'cv_url' => $lamaran->cv_url,
                'created_at' => $lamaran->created_at,
            ],
        ], 201);
    }

    public function show(Request $request, Lamaran $lamaran)
    {
        // admin boleh, pelamar hanya miliknya
        if ($request->user()->role !== 'admin' && $lamaran->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $lamaran->load(['lowongan', 'user']);

        return response()->json([
            'id' => $lamaran->id,
            'user_id' => $lamaran->user_id,
            'lowongan_id' => $lamaran->lowongan_id,
            'deskripsi_lamaran' => $lamaran->deskripsi_lamaran,
            'cv_file' => $lamaran->cv_file,
            'cv_url' => $lamaran->cv_url,
            'created_at' => $lamaran->created_at,
            'lowongan' => $lamaran->lowongan,
            'user' => [
                'id' => $lamaran->user->id,
                'name' => $lamaran->user->name,
                'email' => $lamaran->user->email,
                'role' => $lamaran->user->role,
            ],
        ], 200);
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        // pelamar hanya bisa update miliknya; admin (opsional) bisa update semua -> di soal tidak wajib
        if ($request->user()->role !== 'admin' && $lamaran->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'lowongan_id' => ['required', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        if ($request->hasFile('cv_file')) {
            if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }
            $lamaran->cv_file = $request->file('cv_file')->store('cv', 'public');
        }

        $lamaran->lowongan_id = $validated['lowongan_id'];
        $lamaran->deskripsi_lamaran = $validated['deskripsi_lamaran'];
        $lamaran->save();

        return response()->json([
            'message' => 'Updated',
            'data' => [
                'id' => $lamaran->id,
                'user_id' => $lamaran->user_id,
                'lowongan_id' => $lamaran->lowongan_id,
                'deskripsi_lamaran' => $lamaran->deskripsi_lamaran,
                'cv_file' => $lamaran->cv_file,
                'cv_url' => $lamaran->cv_url,
                'updated_at' => $lamaran->updated_at,
            ],
        ], 200);
    }

    public function destroy(Request $request, Lamaran $lamaran)
    {
        // admin boleh hapus semua
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();

        return response()->json(['message' => 'Deleted'], 200);
    }
}
