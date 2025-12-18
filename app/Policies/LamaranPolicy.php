<?php

namespace App\Policies;

use App\Models\Lamaran;
use App\Models\User;

class LamaranPolicy
{
    public function view(User $user, Lamaran $lamaran): bool
    {
        return $user->role === 'admin' || $lamaran->user_id === $user->id;
    }

    public function update(User $user, Lamaran $lamaran): bool
    {
        return $lamaran->user_id === $user->id; // hanya pemilik (pelamar)
    }

    public function delete(User $user, Lamaran $lamaran): bool
    {
        return $user->role === 'admin'; // admin boleh hapus semua
    }
}
