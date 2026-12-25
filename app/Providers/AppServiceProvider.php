<?php

namespace App\Providers;

use App\Enums\Status;
use App\Models\AdminNotify;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('menus', $this->app->make(MenuRepositoryInterface::class)->active());
            $view->with('settings', $this->app->make(SettingRepositoryInterface::class)->current());
        });

        View::share('unread_notify', AdminNotify::where('status', Status::Inactive->value)->latest()->take(10)->get());
        View::share('read_notify', AdminNotify::where('status', Status::Active->value)->latest()->take(2)->get());
    }
}
