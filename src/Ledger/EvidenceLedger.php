<?php
declare(strict_types=1);

namespace BlackCat\Integrity\Ledger;

final class EvidenceLedger
{
    public function __construct(private readonly string $file)
    {
        $dir = dirname($file);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException("Unable to create directory {$dir}");
        }
    }

    /**
     * @param array<string,mixed> $payload
     */
    public function append(array $payload): array
    {
        $payload['timestamp'] = time();
        $payload['hash'] = hash('sha512', json_encode($payload, JSON_UNESCAPED_SLASHES));
        file_put_contents($this->file, json_encode($payload) . PHP_EOL, FILE_APPEND);

        return $payload;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        if (!is_file($this->file)) {
            return [];
        }

        $entries = [];
        foreach (file($this->file, FILE_IGNORE_NEW_LINES) as $line) {
            $decoded = json_decode($line, true);
            if (is_array($decoded)) {
                $entries[] = $decoded;
            }
        }

        return $entries;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function tail(int $limit = 20): array
    {
        $all = $this->all();
        return array_slice($all, -$limit);
    }
}
