<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';
require __DIR__ . '/../src/bootstrap.php';

use BlackCat\Integrity\Config\IntegrityConfig;
use BlackCat\Integrity\EvidenceSigner;
use BlackCat\Integrity\Signing\SigningKeyStore;
use BlackCat\Integrity\Verifier;

blackcat_integrity_register_psr4();

$config = IntegrityConfig::fromFile(__DIR__ . '/../config/example.integrity.php');
$service = blackcat_integrity_service($config);

$entry = $service->record('smoke.test', ['foo' => 'bar']);
assert($entry['type'] === 'smoke.test');

$tail = $service->tail(1);
assert(count($tail) >= 1);

$store = new SigningKeyStore($config);
$secret = $store->secretKey();
assert($secret !== '');
$signer = new EvidenceSigner($service, $secret);
$result = $signer->recordAndSign('smoke.test.sign', ['bar' => 'baz']);

$public = $store->publicKey();
assert($public !== '');
$signature = base64_decode($result['signature'], true);
assert(is_string($signature));

$verifier = new Verifier($public);
assert($verifier->verifySignature($result['entry'], $signature));

echo "Integrity smoke test ok\n";
