<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Config;

use InvalidArgumentException;

final class IntegrityConfig
{
    /** @var array<string,mixed> */
    private array $payload;

    private function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Integrity config missing: {$path}");
        }

        $data = require $path;
        if (!is_array($data)) {
            throw new InvalidArgumentException('Integrity config must return array');
        }

        return new self(self::resolve($data));
    }

    public function ledgerPath(): string
    {
        return (string) ($this->payload['ledger_path'] ?? (__DIR__ . '/../../var/ledger.ndjson'));
    }

    public function telemetryFile(): ?string
    {
        $file = $this->payload['telemetry']['prometheus_file'] ?? null;
        return $file ? (string) $file : null;
    }

    public function cryptoContext(): string
    {
        return (string) ($this->payload['crypto']['context'] ?? 'integrity.envelope');
    }

    public function messagingTopic(): ?string
    {
        $topic = $this->payload['messaging']['topic'] ?? null;
        return $topic ? (string) $topic : null;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function storageDefinition(): ?array
    {
        $storage = $this->payload['storage'] ?? null;
        return is_array($storage) ? $storage : null;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function governanceDefinition(): ?array
    {
        $governance = $this->payload['governance'] ?? null;
        return is_array($governance) ? $governance : null;
    }

    public function signingSecretFile(): ?string
    {
        $file = $this->payload['signing']['secret_file'] ?? null;
        return $file ? (string) $file : null;
    }

    public function signingPublicFile(): ?string
    {
        $file = $this->payload['signing']['public_file'] ?? null;
        return $file ? (string) $file : null;
    }

    public function signingPublicEnv(): ?string
    {
        $env = $this->payload['signing']['public_env'] ?? null;
        return $env ? (string) $env : null;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function payoutDefinition(): ?array
    {
        $payout = $this->payload['payout'] ?? null;
        return is_array($payout) ? $payout : null;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function complianceDefinition(): ?array
    {
        $compliance = $this->payload['compliance'] ?? null;
        return is_array($compliance) ? $compliance : null;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolve(mixed $value): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                $path = $m[1];
                return is_file($path) ? trim((string) file_get_contents($path)) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolve($inner);
            }
            return $resolved;
        }

        return $value;
    }
}
