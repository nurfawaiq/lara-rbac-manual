<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Mahasiswa;

class MahasiswaPolicy
{
    public function viewAny(User $user)
    {
        return $user->hasRole('super') || $user->hasRole('admin') || $user->hasRole('user');
    }
    public function view(User $user, Mahasiswa $mahasiswa)
    {
        return $this->viewAny($user);
    }
    public function create(User $user)
    {
        return $user->hasRole('super') || $user->hasRole('admin');
    }
    public function update(User $user, Mahasiswa $mahasiswa)
    {
        return $user->hasRole('super');
    }
    public function delete(User $user, Mahasiswa $mahasiswa)
    {
        return $user->hasRole('super');
    }
}
