<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    /**
     * Fungsi untuk mendaftarkan pengguna baru dan menghasilkan token.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        // Validasi input dari pengguna
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'], // Minimal 8 karakter
        ]);

        // Membuat pengguna baru setelah validasi berhasil
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Enkripsi password
        ]);

        // Membuat token untuk pengguna yang baru terdaftar
        $token = $user->createToken('jobfinder-token')->plainTextToken;

        // Mengembalikan response berupa token
        return response()->json([
            'message' => 'User registered successfully', // Pesan sukses
            'token' => $token, // Token akses
            'user' => [ // Data pengguna yang terdaftar
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ], 201); // Status code 201: Created
    }
}
