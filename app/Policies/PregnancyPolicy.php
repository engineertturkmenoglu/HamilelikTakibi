<?php

namespace App\Policies;

use App\Models\Pregnancy;
use App\Models\User;

class PregnancyPolicy
{
    public function view(User $user, Pregnancy $pregnancy): bool
    {
        return $pregnancy->user_id === $user->id;
    }

    public function update(User $user, Pregnancy $pregnancy): bool
    {
        return $pregnancy->user_id === $user->id;
    }

    public function delete(User $user, Pregnancy $pregnancy): bool
    {
        return $pregnancy->user_id === $user->id;
    }
}
