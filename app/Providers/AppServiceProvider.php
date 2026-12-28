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
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
        \Carbon\Carbon::setLocale(config('app.locale', 'id'));

        Paginator::useBootstrapFive();
        Blade::withoutDoubleEncoding();

        require_once app_path('Services/IdEncryptionHelper.php');

        // Register Container Activity Observers for Comprehensive Audit Logging
        Container::observe(ContainerObserver::class);
        ContainerDetail::observe(ContainerDetailObserver::class);
        ContainerReceiving::observe(ContainerReceivingObserver::class);
        ContainerDelivery::observe(ContainerDeliveryObserver::class);

        // Register Wildcard Eloquent Listeners for SuperAdmin Activity Notifications
        \Illuminate\Support\Facades\Event::listen('eloquent.created: *', function (string $eventName, array $payload) {
            if (($payload[0] ?? null) instanceof \Illuminate\Database\Eloquent\Model) {
                \App\Services\ActivityNotificationService::captureModelEvent('created', $payload[0]);
            }
        });
        \Illuminate\Support\Facades\Event::listen('eloquent.updated: *', function (string $eventName, array $payload) {
            if (($payload[0] ?? null) instanceof \Illuminate\Database\Eloquent\Model) {
                \App\Services\ActivityNotificationService::captureModelEvent('updated', $payload[0]);
            }
        });
        \Illuminate\Support\Facades\Event::listen('eloquent.deleted: *', function (string $eventName, array $payload) {
            if (($payload[0] ?? null) instanceof \Illuminate\Database\Eloquent\Model) {
                \App\Services\ActivityNotificationService::captureModelEvent('deleted', $payload[0]);
            }
        });
    }
}
