<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Lamaran;
use Illuminate\Support\Facades\Hash;

// API Login
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    return response()->json(['token' => $user->createToken('token')->plainTextToken]);
});

// API CRUD Lamaran
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/lamarans', function () {
        return Lamaran::all();
    });
    Route::post('/lamarans', [LamaranController::class, 'store']);
});