<?php
declare(strict_types=1);

namespace BlackCat\Integrity;

final class Verifier
{
    public function __construct(
        private readonly string $publicKey
    ) {}

    public function verifySignature(array $entry, string $signature): bool
    {
        $payload = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            return false;
        }
        return sodium_crypto_sign_verify_detached($signature, $payload, $this->publicKey);
    }
}
