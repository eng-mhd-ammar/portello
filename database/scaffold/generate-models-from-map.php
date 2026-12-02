<?php

declare(strict_types=1);

/**
 * Generate model classes with relationships only.
 * Run: php database/scaffold/generate-models-from-map.php
 */
$root = dirname(__DIR__, 2);

function writeModel(string $root, string $module, string $class, string $body): void
{
    $path = "$root/Modules/$module/Models/$class.php";
    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }
    file_put_contents($path, $body);
}

function fqcn(string $module, string $class): string
{
    return "Modules\\{$module}\\Models\\{$class}";
}

/** @param array<int, string> $uses */
function buildModel(
    string $module,
    string $class,
    string $extends,
    array $uses,
    array $traits,
    array $relationMethods,
    array $extraMethods = []
): string {
    $namespace = fqcn($module, $class);
    $useLines = array_unique(array_merge(
        ['Illuminate\\Database\\Eloquent\\Relations\\BelongsTo'],
        ['Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany'],
        ['Illuminate\\Database\\Eloquent\\Relations\\HasMany'],
        ['Illuminate\\Database\\Eloquent\\Relations\\HasOne'],
        $uses
    ));
    sort($useLines);
    $imports = implode("\n", array_map(static fn (string $u) => "use {$u};", $useLines));
    $traitBlock = $traits === [] ? '' : "\n    use ".implode(', ', $traits).';';
    $methods = implode("\n\n", array_merge($relationMethods, $extraMethods));

    return <<<PHP
<?php

namespace Modules\\{$module}\\Models;

{$imports}

class {$class} extends {$extends}
{{$traitBlock}
{$methods}
}

PHP;
}

// IAM Role & Permission
writeModel($root, 'IAM', 'Role', <<<'PHP'
<?php

namespace Modules\IAM\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
}
PHP);

writeModel($root, 'IAM', 'Permission', <<<'PHP'
<?php

namespace Modules\IAM\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
}
PHP);

require __DIR__.'/write-models.php';

$defs = [
    ['Billing', 'Subscription', 'WorkspaceOwnedModel', ['Modules\\Core\\Models\\WorkspaceOwnedModel', 'Modules\\Plans\\Models\\Plan'], [], [
        "    public function plan(): \\Illuminate\\Database\\Eloquent\\Relations\\BelongsTo\n    {\n        return \$this->belongsTo(Plan::class);\n    }",
        "    public function items(): \\Illuminate\\Database\\Eloquent\\Relations\\HasMany\n    {\n        return \$this->hasMany(SubscriptionItem::class);\n    }",
        "    public function usages(): \\Illuminate\\Database\\Eloquent\\Relations\\HasMany\n    {\n        return \$this->hasMany(SubscriptionUsage::class);\n    }",
    ]],
];

// Load hand-written bodies for accuracy (relationships mirror migrations)
$manifest = require __DIR__.'/models-manifest.php';

foreach ($manifest as $entry) {
    writeModel($root, $entry['module'], $entry['class'], $entry['body']);
}

echo count($manifest)." models from manifest (+ IAM, User, Workspace group from write-models).\n";
