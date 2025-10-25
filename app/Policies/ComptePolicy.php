<?php

namespace App\Policies;

use App\Models\Compte;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComptePolicy
{
    use HandlesAuthorization;

    public function view(User $user, Compte $compte)
    {
        return $user->id === $compte->user_id;
    }

    public function update(User $user, Compte $compte)
    {
        return $user->id === $compte->user_id;
    }

    public function delete(User $user, Compte $compte)
    {
        return $user->id === $compte->user_id;
    }
}