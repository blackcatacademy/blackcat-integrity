<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Governance\GovernanceManager;
use RuntimeException;
use Throwable;

final class GovernanceBridge
{
    private function __construct(
        private readonly ?GovernanceManager $manager,
        private readonly string $fallbackFile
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

        $root = IntegrationHelpers::repoPath('blackcat-governance');
        $src = $root . '/src';
        $fallback = (string) ($definition['fallback_file'] ?? ($root . '/var/integrity.ndjson'));
        $manager = null;

        if (is_dir($src) && self::dependenciesAvailable($root)) {
            require_once $root . '/vendor/autoload.php';
            IntegrationHelpers::psr4('BlackCat\\Governance\\', $src);
            try {
                $policyDir = (string) ($definition['policy_dir'] ?? ($root . '/policies'));
                $manager = GovernanceManager::boot($policyDir);
            } catch (Throwable) {
                $manager = null;
            }
        }

        if (!is_dir(dirname($fallback))) {
            mkdir(dirname($fallback), 0777, true);
        }

        return new self($manager, $fallback);
    }

    /**
     * @param array<string,mixed> $entry
     */
    public function record(array $entry): void
    {
        if ($this->manager) {
            $this->manager->applyPolicy([
                'id' => 'integrity.evidence',
                'name' => 'Integrity Evidence Dispatch',
                'category' => 'integrity',
                'rules' => ['log-only'],
                'entry' => $entry,
            ]);
            return;
        }

        file_put_contents($this->fallbackFile, json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }

    private static function dependenciesAvailable(string $root): bool
    {
        $autoload = $root . '/vendor/autoload.php';
        return is_file($autoload);
    }
}
