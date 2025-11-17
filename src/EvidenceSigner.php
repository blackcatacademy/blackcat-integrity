<?php
declare(strict_types=1);

namespace BlackCat\Integrity;

final class EvidenceSigner
{
    public function __construct(
        private readonly EvidenceService $service,
        private readonly string $secretKey,
    ) {}

    /**
     * @param array<string,mixed> $metadata
     */
    public function recordAndSign(string $type, array $metadata): array
    {
        $entry = $this->service->record($type, $metadata);
        $payload = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            throw new \RuntimeException('Failed to encode entry');
        }
        $signature = sodium_crypto_sign_detached($payload, $this->secretKey);
        return [
            'entry' => $entry,
            'signature' => base64_encode($signature),
        ];
    }
}
