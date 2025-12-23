<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';
require __DIR__ . '/../src/bootstrap.php';

use BlackCat\Integrity\Config\IntegrityConfig;
use BlackCat\Integrity\EvidenceSigner;
use BlackCat\Integrity\TrustKernel\CanonicalJson;
use BlackCat\Integrity\TrustKernel\RootUriReceiptV1;
use BlackCat\Integrity\TrustKernel\Sha256Merkle;
use BlackCat\Integrity\TrustKernel\TrustPolicyV1;
use BlackCat\Integrity\TrustKernel\UriHasher;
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

$entries = [
    'b.txt' => '0x' . hash('sha256', 'b'),
    'a.txt' => '0x' . hash('sha256', 'a'),
];
$root1 = Sha256Merkle::root($entries);
$root2 = Sha256Merkle::root([
    'a.txt' => '0x' . hash('sha256', 'a'),
    'b.txt' => '0x' . hash('sha256', 'b'),
]);
assert($root1 === $root2);
assert(preg_match('/^0x[a-f0-9]{64}$/', $root1) === 1);

$policy = new TrustPolicyV1('root_uri', 180);
$policyHash1 = $policy->hashBytes32();
$policyHash2 = CanonicalJson::sha256Bytes32($policy->toArray());
assert($policyHash1 === $policyHash2);

$uri = 'https://example.com/blackcat/manifest.json';
$uriHash = UriHasher::sha256Bytes32($uri);
assert(preg_match('/^0x[a-f0-9]{64}$/', $uriHash) === 1);

$receipt = new RootUriReceiptV1('blackcat.trust.instance_genesis', $root1, $uri, $policy, ['env' => 'test']);
$receiptHash = $receipt->hashBytes32();
assert(preg_match('/^0x[a-f0-9]{64}$/', $receiptHash) === 1);

echo "Integrity smoke test ok\n";
