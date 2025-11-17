<?php

declare(strict_types=1);

namespace BlackCat\Integrity;

use BlackCat\Integrity\Integration\ComplianceBridge;
use BlackCat\Integrity\Integration\CryptoBridge;
use BlackCat\Integrity\Integration\GovernanceBridge;
use BlackCat\Integrity\Integration\MessagingBridge;
use BlackCat\Integrity\Integration\PayoutBridge;
use BlackCat\Integrity\Integration\StorageBridge;
use BlackCat\Integrity\Ledger\EvidenceLedger;
use BlackCat\Integrity\Telemetry\MetricsEmitter;

final class EvidenceService
{
    public function __construct(
        private readonly EvidenceLedger $ledger,
        private readonly MetricsEmitter $metrics,
        private readonly ?StorageBridge $storage = null,
        private readonly ?CryptoBridge $crypto = null,
        private readonly ?MessagingBridge $messaging = null,
        private readonly ?GovernanceBridge $governance = null,
        private readonly ?PayoutBridge $payout = null,
        private readonly ?ComplianceBridge $compliance = null,
    ) {
    }

    /**
     * @param array<string,mixed> $metadata
     */
    public function record(string $type, array $metadata): array
    {
        $entry = [
            'id' => bin2hex(random_bytes(8)),
            'type' => $type,
            'metadata' => $metadata,
        ];

        $sealed = $this->crypto?->seal($entry);
        if ($sealed !== null) {
            $entry['sealed'] = $sealed;
        }

        $stored = $this->ledger->append($entry);
        $this->storage?->store($stored);
        $this->metrics->counter('integrity_records_total', ['type' => $type])->inc();
        $payload = $stored + ['timestamp' => $stored['timestamp'] ?? time()];
        $this->messaging?->publish($payload);
        $this->governance?->record($payload);
        $this->payout?->record($payload);
        $this->compliance?->record($payload);

        return $stored;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        return $this->ledger->all();
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function tail(int $limit = 20): array
    {
        return $this->ledger->tail($limit);
    }
}
