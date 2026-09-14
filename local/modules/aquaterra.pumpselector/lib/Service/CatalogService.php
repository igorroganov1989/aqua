<?php

declare(strict_types=1);

namespace Aquaterra\Pumpselector\Service;

use Bitrix\Main\IO\File;
use RuntimeException;

final class CatalogService
{
    /** @var array<string, mixed>|null */
    private ?array $catalog = null;

    /** @return array<string, mixed> */
    public function getCatalog(): array
    {
        if ($this->catalog !== null) {
            return $this->catalog;
        }

        $path = dirname(__DIR__, 2) . '/data/pumps.json';
        if (!File::isFileExists($path)) {
            throw new RuntimeException('Pump catalog file is not found.');
        }

        $decoded = json_decode(File::getFileContents($path), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($decoded) || !isset($decoded['pumps'], $decoded['filters'])) {
            throw new RuntimeException('Pump catalog has an invalid structure.');
        }

        return $this->catalog = $decoded;
    }

    /** @return array<string, mixed> */
    public function getFilters(): array
    {
        return (array)$this->getCatalog()['filters'];
    }

    /** @return list<array<string, mixed>> */
    public function getPumps(): array
    {
        return array_values(array_filter(
            (array)$this->getCatalog()['pumps'],
            static fn(mixed $pump): bool => is_array($pump)
        ));
    }
}
