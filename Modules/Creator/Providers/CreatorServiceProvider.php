<?php

namespace Modules\Creator\Providers;

use Illuminate\Support\ServiceProvider;

class CreatorServiceProvider extends ServiceProvider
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
