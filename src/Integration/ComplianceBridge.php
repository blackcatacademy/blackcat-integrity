<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Compliance\ComplianceService;
use Throwable;

final class ComplianceBridge
{
    private function __construct(
        private readonly ComplianceService $service,
        private readonly string $action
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

        $root = IntegrationHelpers::repoPath('blackcat-compliance');
        $src = $root . '/src';
        if (!is_dir($src)) {
            return null;
        }

        require_once $src . '/autoload.php';

        try {
            $config = isset($definition['config_file']) && is_file($definition['config_file'])
                ? require $definition['config_file']
                : [];
            if (!is_array($config)) {
                $config = [];
            }
            if (isset($config['checklists_dir']) && !isset($config['checklists'])) {
                $config['checklists'] = $config['checklists_dir'];
            }
            $service = new ComplianceService($config);
            $action = (string) ($definition['action'] ?? 'integrity.evidence');
            return new self($service, $action);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<string,mixed> $entry
     */
    public function record(array $entry): void
    {
        $this->service->audit($this->action, $entry);
    }
}
