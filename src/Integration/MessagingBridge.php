<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Messaging\Config\MessagingConfig;
use BlackCat\Messaging\MessagingManager;
use Throwable;

final class MessagingBridge
{
    private function __construct(
        private readonly MessagingManager $manager,
        private readonly string $topic
    ) {
    }

    public static function boot(?string $topic): ?self
    {
        if ($topic === null || !class_exists(MessagingManager::class)) {
            return null;
        }

        try {
            $config = MessagingConfig::fromEnv();
            $manager = MessagingManager::boot($config);
            return new self($manager, $topic);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<string,mixed> $event
     */
    public function publish(array $event): void
    {
        $this->manager->publish($this->topic, $event, ['source' => 'blackcat-integrity']);
    }
}
