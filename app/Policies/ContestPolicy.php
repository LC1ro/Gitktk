<?php

namespace App\Policies;

use App\Models\Contest;
use App\Models\User;

class ContestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Contest $contest): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Contest $contest): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Contest $contest): bool
    {
        return $user->isAdmin();
    }
}
