<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveBalance;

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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                if (!$view->offsetExists('balance')) {
                    $balance = LeaveBalance::where('user_id', $user->id)
                        ->where('year', date('Y'))
                        ->first();
                    $view->with('balance', $balance);
                }
            }
        });
    }
}
