<?php

declare(strict_types=1);

namespace BlackCat\Integrity\Signing;

use BlackCat\Integrity\Config\IntegrityConfig;
use RuntimeException;

final class SigningKeyStore
{
    public function __construct(private readonly IntegrityConfig $config)
    {
    }

    public function secretKey(): string
    {
        $file = $this->config->signingSecretFile();
        if ($file === null) {
            return '';
        }

        if (!is_file($file)) {
            $this->initializeKeypair($file);
        }

        $encoded = trim((string) file_get_contents($file));
        $key = base64_decode($encoded, true);
        return $key !== false ? $key : '';
    }

    public function publicKey(): string
    {
        $publicFile = $this->config->signingPublicFile();
        if ($publicFile && is_file($publicFile)) {
            $encoded = trim((string) file_get_contents($publicFile));
            $key = base64_decode($encoded, true);
            if ($key !== false) {
                return $key;
            }
        }

        $env = $this->config->signingPublicEnv();
        if ($env) {
            $value = getenv($env);
            if ($value) {
                $key = base64_decode($value, true);
                if ($key !== false) {
                    return $key;
                }
            }
        }

        $secret = $this->secretKey();
        if ($secret !== '') {
            return sodium_crypto_sign_publickey_from_secretkey($secret);
        }

        return '';
    }

    private function initializeKeypair(string $secretFile): void
    {
        $pair = sodium_crypto_sign_keypair();
        $secret = sodium_crypto_sign_secretkey($pair);
        $public = sodium_crypto_sign_publickey($pair);

        $secretDir = dirname($secretFile);
        if (!is_dir($secretDir) && !mkdir($secretDir, 0777, true) && !is_dir($secretDir)) {
            throw new RuntimeException("Failed to create {$secretDir}");
        }
        file_put_contents($secretFile, base64_encode($secret));

        $publicFile = $this->config->signingPublicFile() ?? ($secretFile . '.pub');
        $publicDir = dirname($publicFile);
        if (!is_dir($publicDir) && !mkdir($publicDir, 0777, true) && !is_dir($publicDir)) {
            throw new RuntimeException("Failed to create {$publicDir}");
        }
        file_put_contents($publicFile, base64_encode($public));
    }
}
