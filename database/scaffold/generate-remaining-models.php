<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);

function writeModel(string $root, string $module, string $class, string $body): void
{
    $path = "$root/Modules/$module/Models/$class.php";
    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }
    file_put_contents($path, $body);
}

$files = glob(__DIR__.'/models/*.php');
sort($files);

foreach ($files as $file) {
    $data = include $file;
    writeModel($root, $data['module'], $data['class'], $data['body']);
}

echo count($files)." model files generated.\n";
