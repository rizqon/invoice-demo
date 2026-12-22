<?php

namespace App\Providers;

use App\Sentry\QueuedHttpClient;
use Illuminate\Support\ServiceProvider;
use Sentry\ClientBuilder;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Send Sentry reports through the Redis queue (Horizon) instead of synchronously.
        $this->app->extend(ClientBuilder::class, function (ClientBuilder $builder) {
            $builder->getOptions()->setHttpClient(new QueuedHttpClient());

            return $builder;
        });
    }

    public function boot(): void
    {
        //
    }
}
