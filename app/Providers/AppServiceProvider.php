<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Form;
use App\Policies\FormPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        
        Gate::policy(Form::class, FormPolicy::class);

        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('app_settings')) {
                    $logo = DB::table('app_settings')->where('key', 'logo_path')->value('value');
                    $view->with('appLogo', $logo ?: null);
                } else {
                    $view->with('appLogo', null);
                }
            } catch (\Exception $e) {
                $view->with('appLogo', null);
            }
        });
    }
}
