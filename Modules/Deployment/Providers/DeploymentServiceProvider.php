<?php

namespace Modules\Deployment\Providers;

use Illuminate\Support\ServiceProvider;

class DeploymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/migrations');
    }
}
