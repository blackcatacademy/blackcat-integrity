<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

final class IntegrationHelpers
{
    public static function repoPath(string $repo): string
    {
        return dirname(__DIR__, 3) . '/' . $repo;
    }

    public static function psr4(string $prefix, string $baseDir): void
    {
        if (!is_dir($baseDir)) {
            return;
        }

        spl_autoload_register(static function (string $class) use ($prefix, $baseDir): void {
            if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = $baseDir . '/' . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require $file;
            }
        });
    }
}
