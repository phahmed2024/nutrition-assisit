<?php

namespace App\Providers;

use App\Models\Subscription;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;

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
        Vite::prefetch(concurrency: 3);
        View::composer('*', function ($view) {
            $view->with('user', Auth::user());
            // Deactivate expired subscriptions whenever the app boots
            Subscription::where('active', true)
                ->where('end', '<', now())
                ->update(['active' => false]);
        });
          Blade::directive('fraction', function ($expression) {
            return "<?php echo App\Helpers\NumberHelper::decimalToFraction({$expression}); ?>";
        });
    }
}
