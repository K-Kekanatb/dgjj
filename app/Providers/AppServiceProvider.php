<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->defineAuthorizationGates();
    }

    /**
     * Define authorization gates for role-based access control.
     */
    protected function defineAuthorizationGates(): void
    {
        // Admin gate: Check if user has admin role
        Gate::define('admin', function ($user) {
            return strtoupper($user->role) === 'ADMIN';
        });

        // Owner gate: Check if user has owner role
        Gate::define('owner', function ($user) {
            return strtoupper($user->role) === 'OWNER';
        });

        // Student gate: Check if user has student role
        Gate::define('student', function ($user) {
            return strtoupper($user->role) === 'STUDENT';
        });

        // Can manage listings (admin can manage all, owners can manage their own)
        Gate::define('manage-listings', function ($user) {
            return in_array(strtoupper($user->role), ['ADMIN', 'OWNER']);
        });

        // Can verify listings (admin only)
        Gate::define('verify-listings', function ($user) {
            return strtoupper($user->role) === 'ADMIN';
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn(): ?Password => app()->isProduction()
                ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
                : null,
        );
    }
}
