<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;

class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        View::composer('*', function ($view) {
            try {
                if (\Schema::hasTable('users')) {
                    $view->with('user', User::with('profiles')->first());
                } else { $view->with('user', null); }
            } catch (\Exception $e) { $view->with('user', null); }
        });
    }
}