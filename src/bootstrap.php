<?php

declare(strict_types=1);

use BlackCat\Integrity\Config\IntegrityConfig;
use BlackCat\Integrity\EvidenceService;
use BlackCat\Integrity\Integration\ComplianceBridge;
use BlackCat\Integrity\Integration\CryptoBridge;
use BlackCat\Integrity\Integration\GovernanceBridge;
use BlackCat\Integrity\Integration\MessagingBridge;
use BlackCat\Integrity\Integration\PayoutBridge;
use BlackCat\Integrity\Integration\StorageBridge;
use BlackCat\Integrity\Ledger\EvidenceLedger;
use BlackCat\Integrity\Telemetry\MetricsEmitter;

function blackcat_integrity_register_psr4(): void
{
    blackcat_integrity_psr4('BlackCat\\Crypto\\', __DIR__ . '/../../blackcat-crypto/src');
    blackcat_integrity_psr4('BlackCat\\Messaging\\', __DIR__ . '/../../blackcat-messaging/src');
}

function blackcat_integrity_service(IntegrityConfig $config): EvidenceService
{
    $ledger = new EvidenceLedger($config->ledgerPath());
    $metrics = new MetricsEmitter($config->telemetryFile());
    $storage = StorageBridge::boot($config->storageDefinition());
    $crypto = CryptoBridge::boot($config->cryptoContext());
    $messaging = MessagingBridge::boot($config->messagingTopic());
    $governance = GovernanceBridge::boot($config->governanceDefinition());
    $payout = PayoutBridge::boot($config->payoutDefinition());
    $compliance = ComplianceBridge::boot($config->complianceDefinition());

    return new EvidenceService($ledger, $metrics, $storage, $crypto, $messaging, $governance, $payout, $compliance);
}

function blackcat_integrity_psr4(string $prefix, string $baseDir): void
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
