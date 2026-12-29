<?php

namespace App\Policies;

use App\Models\AnggotaKeluarga;
use App\Models\KepalaKeluarga;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnggotaKeluargaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, KepalaKeluarga $kepalaKeluarga): Response
    {
        return $user->id === $kepalaKeluarga->user_id ? Response::allow() : Response::deny('Akses ditolak: data bukan milik keluarga anda');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AnggotaKeluarga $anggotaKeluarga): bool
    {
        return false;
    }
}
