<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Campaign $campaign): bool
    {
        if ($campaign->status === 'aktif') {
            return true;
        }

        return $user !== null && in_array($user->role, ['amil', 'auditor'], true);
    }

    public function create(User $user): bool
    {
        return $user->role === 'amil';
    }

    public function update(User $user, Campaign $campaign): bool
    {
        return $user->role === 'amil';
    }

    public function delete(User $user, Campaign $campaign): bool
    {
        return $user->role === 'amil';
    }
}
