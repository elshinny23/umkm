<?php

namespace App\Providers;

use App\Support\Cart;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Carbon::setLocale('id');

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        // @rupiah($angka) -> "Rp 1.250.000"
        Blade::directive('rupiah', fn ($expression) => "<?php echo e(\\App\\Support\\Format::rupiah($expression)); ?>");

        // Jumlah item keranjang di navbar
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
