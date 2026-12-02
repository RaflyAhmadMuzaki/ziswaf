<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\User;
use App\Policies\AuditLogPolicy;
use App\Policies\CampaignPolicy;
use App\Policies\DistributionPolicy;
use App\Policies\DonationPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::policy(Campaign::class, CampaignPolicy::class);
        Gate::policy(Donation::class, DonationPolicy::class);
        Gate::policy(Distribution::class, DistributionPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);

        Gate::define('manage-settings', fn (User $user): bool => $user->role === 'amil');
        Gate::define('manage-staff', fn (User $user): bool => $user->role === 'auditor');
        Gate::define('view-macro-finance', fn (User $user): bool => in_array($user->role, ['amil', 'auditor'], true));

        // ETHICS: Auditor hanya berhak melihat agregat makro dan audit log tanpa akses ke data pribadi donatur (larangan tajassus & data minimization).
        Gate::define('view-donor-pii', fn (User $user): bool => $user->role === 'amil');

        RateLimiter::for('login', function (Request $request): Limit {
            $email = mb_strtolower(trim((string) $request->input('email', '')));

            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
