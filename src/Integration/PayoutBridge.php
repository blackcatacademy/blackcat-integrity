<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Integration;

use BlackCat\Payout\Component\ComponentRegistry;
use BlackCat\Payout\Ledger\LedgerWriter;
use BlackCat\Payout\Ledger\PayoutEntry;
use Throwable;

final class PayoutBridge
{
    private function __construct(
        private readonly ComponentRegistry $components,
        private readonly LedgerWriter $ledger,
        private readonly float $amountPerEvidence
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

        $root = IntegrationHelpers::repoPath('blackcat-payout');
        $src = $root . '/src';
        if (!is_dir($src)) {
            return null;
        }

        require_once $src . '/autoload.php';

        try {
            $componentsDir = $definition['components_dir'] ?? IntegrationHelpers::repoPath('blackcat-marketplace') . '/components';
            $ledgerPath = $definition['ledger_path'] ?? (__DIR__ . '/../../var/payout-ledger.ndjson');
            $amount = (float) ($definition['amount_per_evidence'] ?? 1.0);
            $registry = new ComponentRegistry((string) $componentsDir);
            $ledger = new LedgerWriter((string) $ledgerPath);
            return new self($registry, $ledger, $amount);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param array<string,mixed> $entry
     */
    public function record(array $entry): void
    {
        $metadata = $entry['metadata'] ?? [];
        $componentId = $metadata['component_id'] ?? $metadata['component'] ?? null;
        if (!is_string($componentId) || $componentId === '') {
            return;
        }

        $component = $this->components->get($componentId);
        if ($component === null) {
            return;
        }

        $amount = $this->amountPerEvidence * (float) ($metadata['weight'] ?? 1);
        $payout = new PayoutEntry(
            developerId: $component->authorId(),
            developerName: $component->authorName(),
            componentId: $component->id(),
            amount: $amount,
            metadata: [
                'evidence_id' => $entry['id'] ?? null,
                'type' => $entry['type'] ?? null,
                'tags' => $metadata['tags'] ?? [],
            ]
        );

        $this->ledger->append([$payout]);
    }
}
