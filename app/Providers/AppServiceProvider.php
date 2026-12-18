<?php

namespace App\Providers;

use Carbon\CarbonInterval;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Gate;
use App\Models\Admin;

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
        Gate::define('permissions', function (Admin $admin,string $permission) {
            return $admin->hasPermissions($permission);
        });

        //this is use for expirn token
        Passport::tokensExpireIn(CarbonInterval::day(15));
        //refresh token
        Passport::refreshTokensExpireIn(CarbonInterval::day(30));
        //personal access token
        Passport::personalAccessTokensExpireIn(CarbonInterval::months(6));

        /*
        |--------------------------------------------------------------------------
        | Passport OAuth2 Scopes
        |--------------------------------------------------------------------------
        */
        Passport::tokensCan([

            // Admin permissions
            'admin:manage' => 'Manage all system features',

            // Customer permissions
            'users:profile' => 'Manage own profile',
            'products:read' => 'View products',
            'categories:read' => 'View categories',
            'orders:read' => 'View own orders',
            'orders:create' => 'Create orders',
            'orders:update' => 'Update own orders',
            'payments:read' => 'View own payments',
        ]);
    }
}
