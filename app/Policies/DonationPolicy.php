<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function viewAny(User $user): bool
    {
        // ETHICS: Auditor dilarang mengakses daftar transaksi individual untuk mencegah penelusuran identitas donatur (larangan tajassus).
        return in_array($user->role, ['donatur', 'amil'], true);
    }

    public function view(User $user, Donation $donation): bool
    {
        if ($user->role === 'amil') {
            return true;
        }

        return $user->role === 'donatur' && $donation->donatur_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'donatur';
    }

    public function verify(User $user, Donation $donation): bool
    {
        return $user->role === 'amil';
    }

    public function decryptPrayer(User $user, Donation $donation): bool
    {
        // ETHICS: Pesan dan doa terenkripsi hanya boleh didekripsi oleh amil penyalur atau donatur pemiliknya, tidak pernah oleh auditor (larangan tajassus).
        if ($user->role === 'amil') {
            return true;
        }

        return $user->role === 'donatur' && $donation->donatur_id === $user->id;
    }
}
