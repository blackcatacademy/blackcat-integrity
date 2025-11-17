<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Crypto\Config\CryptoConfig;
use BlackCat\Crypto\CryptoManager;
use RuntimeException;
use Throwable;

final class CryptoBridge
{
    private function __construct(
        private readonly CryptoManager $manager,
        private readonly string $context
    ) {
    }

    public static function boot(string $context): ?self
    {
        if (!class_exists(CryptoManager::class)) {
            return null;
        }

        try {
            $config = CryptoConfig::fromEnv();
            $manager = CryptoManager::boot($config);
            return new self($manager, $context);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,string>|null
     */
    public function seal(array $payload): ?array
    {
        try {
            $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($json === false) {
                throw new RuntimeException('Failed to encode payload');
            }
            $envelope = $this->manager->encryptContext($this->context, $json);
            return [
                'context' => $envelope->context,
                'data' => $envelope->encode(),
            ];
        } catch (Throwable) {
            return null;
        }
    }
}
