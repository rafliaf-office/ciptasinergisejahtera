<?php

namespace App\Providers;

use App\Models\Container;
use App\Models\ContainerDetail;
use App\Models\ContainerDelivery;
use App\Models\ContainerReceiving;
use App\Observers\ContainerObserver;
use App\Observers\ContainerDetailObserver;
use App\Observers\ContainerDeliveryObserver;
use App\Observers\ContainerReceivingObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Services/IdEncryptionHelper.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Blade::withoutDoubleEncoding();

        require_once app_path('Services/IdEncryptionHelper.php');

        // Register Container Activity Observers for Comprehensive Audit Logging
        Container::observe(ContainerObserver::class);
        ContainerDetail::observe(ContainerDetailObserver::class);
        ContainerReceiving::observe(ContainerReceivingObserver::class);
        ContainerDelivery::observe(ContainerDeliveryObserver::class);
    }
}
