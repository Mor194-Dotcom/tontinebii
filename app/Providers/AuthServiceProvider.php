<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate pour Admin
        Gate::define('isAdmin', function ($user) {
            return $user->profil === 'ADMIN';
        });

        // Gate pour Gérant
        Gate::define('isGerant', function ($user) {
            return $user->profil === 'GERANT';
        });

        // Gate pour Membre
        Gate::define('isMembre', function ($user) {
            return $user->profil === 'MEMBRE';
        });
    }
}
