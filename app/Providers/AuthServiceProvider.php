<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class, // <-- Daftarkan di sini
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Tidak perlu Gate::define() lagi
    }
}
