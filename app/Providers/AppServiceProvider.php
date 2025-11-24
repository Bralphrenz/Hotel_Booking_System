<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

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
        // Blade directive to display PHP currency converted from USD
        Blade::directive('currency', function ($expression) {
            // Treat stored prices as already in PHP (peso). Do not convert.
            return "<?php echo config('currency.symbol') . number_format(($expression), 2); ?>";
        });
    }
}
