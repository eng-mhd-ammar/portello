<?php

declare(strict_types=1);

/**
 * One-off scaffold: module folders, providers, empty V1 layers, model stubs with relationships.
 * Run: php database/scaffold/generate-module-skeleton.php
 */
$root = dirname(__DIR__, 2);

$v1Dirs = [
    'V1/Controllers',
    'V1/Requests',
    'V1/DTO',
    'V1/Services',
    'V1/Repositories',
    'V1/Resources',
    'V1/Routes',
    'V1/Rules',
    'Providers/V1',
];

$modulesWithMigrations = [
    'Core',
    'IAM',
    'Workspaces',
    'Plans',
    'Billing',
    'Portfolio',
    'Editor',
    'Templates',
    'Marketplace',
    'Creator',
    'Domains',
    'Deployment',
    'Rendering',
    'Storage',
    'Analytics',
    'Notifications',
    'Moderation',
    'Support',
    'Audit',
    'Admin',
];

foreach ($modulesWithMigrations as $module) {
    $base = "$root/Modules/$module";
    foreach (array_merge($v1Dirs, ['Models', 'Database/migrations', 'Enums', 'Policies']) as $dir) {
        $path = "$base/$dir";
        if (! is_dir($path)) {
            mkdir($path, 0755, true);
        }
        $keep = "$path/.gitkeep";
        if (! file_exists($keep) && ! str_contains($dir, 'migrations') && ! str_contains($dir, 'Models')) {
            file_put_contents($keep, '');
        }
    }
}

$providerStub = <<<'PHP'
<?php

namespace Modules\{MODULE}\Providers;

use Illuminate\Support\ServiceProvider;

class {MODULE}ServiceProvider extends ServiceProvider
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

PHP;

foreach ($modulesWithMigrations as $module) {
    $content = str_replace(['{MODULE}'], [$module], $providerStub);
    if ($module === 'Rendering' || $module === 'Core') {
        $content = str_replace(
            "\$this->loadMigrationsFrom(__DIR__.'/../Database/migrations');",
            '//',
            $content
        );
    }
    $providerPath = "$root/Modules/$module/Providers/{$module}ServiceProvider.php";
    if (! is_dir(dirname($providerPath))) {
        mkdir(dirname($providerPath), 0755, true);
    }
    if (! file_exists($providerPath)) {
        file_put_contents($providerPath, $content);
    }
}

echo "Module skeleton directories and providers created.\n";
