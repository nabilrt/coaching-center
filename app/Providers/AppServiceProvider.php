<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Administrators (wildcard permission) bypass every gate.
        Gate::before(fn ($user) => $user->hasPermission('*') ? true : null);

        // Register a gate for every permission in the catalog so `can:slug`
        // middleware and @can() work against the user's role permissions.
        foreach (Role::allPermissionKeys() as $permission) {
            Gate::define($permission, fn ($user) => $user->hasPermission($permission));
        }

        // Share institute branding + theme with every view.
        View::composer('*', function ($view) {
            $branding = [
                'name' => config('app.name'),
                'name_bn' => config('app.name'),
                'logo' => null,
                'address' => '',
                'phone' => '',
                'theme' => '#0F3040',
            ];

            // Guard against boot-time calls before migrations exist.
            if (Schema::hasTable('settings')) {
                $branding['name'] = Setting::get('institute_name', config('app.name'));
                $branding['name_bn'] = Setting::get('institute_name_bn', $branding['name']);
                $branding['logo'] = Setting::get('institute_logo');
                $branding['address'] = Setting::get('institute_address', '');
                $branding['phone'] = Setting::get('institute_phone', '');
                $branding['theme'] = Setting::get('theme_color', '#0F3040');
            }

            $view->with('branding', $branding);
        });
    }
}
