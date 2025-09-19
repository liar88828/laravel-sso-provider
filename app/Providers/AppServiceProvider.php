<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Passport::authorizationView('auth.oauth.authorize');
//        $this->app->scoped(
//            AuthorizationViewResponse::class,
//            DeviceAuthorizationViewResponse::class
//        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
//        Passport::ignoreRoutes();
//
//        Passport::tokensCan([
//            'check-profile' => 'Read user profile',
//        ]);

//        Passport::personalAccessClientId(env('PASSPORT_PERSONAL_CLIENT_ID'));
//
//        // Skip approval screen for first-party clients
//        Passport::routes(function ($router) {
//            $router->forAuthorization();
//        });
    }
}
