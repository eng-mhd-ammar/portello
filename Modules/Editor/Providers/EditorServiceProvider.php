<?php

namespace Modules\Editor\Providers;

use Illuminate\Support\ServiceProvider;

class EditorServiceProvider extends ServiceProvider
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
