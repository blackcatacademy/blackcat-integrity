<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Storage\Client\StorageClient;
use BlackCat\Storage\Config\StorageConfig;
use Throwable;

final class StorageBridge
{
    private function __construct(
        private readonly StorageClient $client,
        private readonly string $prefix
    ) {
    }

    /**
     * @param array<string,mixed>|null $definition
     */
    public static function boot(?array $definition): ?self
    {
        if ($definition === null) {
            return null;
        }

        $root = IntegrationHelpers::repoPath('blackcat-storage') . '/src';
        if (!is_dir($root)) {
            return null;
        }

        require_once $root . '/autoload.php';

        try {
            if (isset($definition['config_file'])) {
                $config = StorageConfig::fromFile($definition['config_file']);
            } else {
                $config = new StorageConfig($definition['drivers'] ?? [], (string) ($definition['default'] ?? 'in-memory'));
            }

            $client = new StorageClient($config);
            return new self($client, (string) ($definition['prefix'] ?? 'integrity/evidence'));
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<string,mixed> $entry
     */
    public function store(array $entry): void
    {
        $id = $entry['id'] ?? bin2hex(random_bytes(8));
        $path = sprintf('%s/%s.json', rtrim($this->prefix, '/'), $id);
        $this->client->put($path, json_encode($entry, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
