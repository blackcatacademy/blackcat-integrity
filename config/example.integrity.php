<?php

declare(strict_types=1);

return [
    'ledger_path' => __DIR__ . '/../var/ledger.ndjson',
    'signing' => [
        'secret_file' => __DIR__ . '/../var/keys/integrity.signing.key',
        'public_file' => __DIR__ . '/../var/keys/integrity.signing.pub',
        'public_env' => 'BLACKCAT_INTEGRITY_PUBKEY',
    ],
    'crypto' => [
        'context' => 'integrity.envelope',
    ],
    'messaging' => [
        'topic' => 'integrity.evidence.events',
    ],
    'storage' => [
        'config_file' => dirname(__DIR__) . '/../blackcat-storage/config/example.storage.php',
        'prefix' => 'integrity/evidence',
    ],
    'governance' => [
        'policy_dir' => dirname(__DIR__) . '/../blackcat-governance/policies',
    ],
    'telemetry' => [
        'prometheus_file' => __DIR__ . '/../var/metrics.prom',
    ],
    'payout' => [
        'components_dir' => dirname(__DIR__) . '/../blackcat-marketplace/components',
        'ledger_path' => __DIR__ . '/../var/payout-ledger.ndjson',
        'amount_per_evidence' => 1.0,
    ],
    'compliance' => [
        'config_file' => dirname(__DIR__) . '/../blackcat-compliance/config/example.compliance.php',
        'action' => 'integrity.evidence',
    ],
];
