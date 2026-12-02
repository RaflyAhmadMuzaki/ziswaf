<?php

namespace App\Policies;

use App\Models\Distribution;
use App\Models\User;

class DistributionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['amil', 'auditor'], true);
    }

    public function view(User $user, Distribution $distribution): bool
    {
        return in_array($user->role, ['amil', 'auditor'], true);
    }

    public function create(User $user): bool
    {
        return $user->role === 'amil';
    }
}
