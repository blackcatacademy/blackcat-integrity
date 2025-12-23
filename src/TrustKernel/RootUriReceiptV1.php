<?php

declare(strict_types=1);

namespace BlackCat\Integrity\TrustKernel;

final class RootUriReceiptV1
{
    /**
     * @param array<string,mixed> $meta
     */
    public function __construct(
        public readonly string $type,
        public readonly string $root,
        public readonly string $uri,
        public readonly TrustPolicyV1 $policy,
        public readonly array $meta = [],
    ) {
        $type = trim($type);
        if ($type === '' || str_contains($type, "\0")) {
            throw new \InvalidArgumentException('Invalid receipt type.');
        }

        $uri = trim($uri);
        if ($uri === '' || str_contains($uri, "\0")) {
            throw new \InvalidArgumentException('Invalid receipt uri.');
        }

        Bytes32::normalizeHex($root);
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        $root = Bytes32::normalizeHex($this->root);
        $uri = trim($this->uri);
        $policy = $this->policy->toArray();

        return [
            'schema_version' => 1,
            'type' => $this->type,
            'root' => $root,
            'uri' => $uri,
            'uri_hash' => UriHasher::sha256Bytes32($uri),
            'policy' => $policy,
            'policy_hash' => CanonicalJson::sha256Bytes32($policy),
            'meta' => $this->meta,
        ];
    }

    public function hashBytes32(): string
    {
        return CanonicalJson::sha256Bytes32($this->toArray());
    }
}

