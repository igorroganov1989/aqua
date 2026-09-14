<?php

declare(strict_types=1);

namespace Aquaterra\Pumpselector\Service;

final class SelectionService
{
    private const CLOSE_TOLERANCE = 0.10;

    public function __construct(private readonly CatalogService $catalogService)
    {
    }

    /**
     * @param array{
     *     q: float,
     *     h: float,
     *     rpm?: int|null,
     *     powerMax?: float|null,
     *     dn?: int|null,
     *     brands?: list<string>,
     *     inStockOnly?: bool
     * } $criteria
     * @return array{designPoint: array{q: float, h: float}, exact: list<array<string, mixed>>, close: list<array<string, mixed>>}
     */
    public function select(array $criteria): array
    {
        $q = $criteria['q'];
        $h = $criteria['h'];
        $exact = [];
        $close = [];

        foreach ($this->catalogService->getPumps() as $pump) {
            if (!$this->passesHardFilters($pump, $criteria)) {
                continue;
            }

            if ($this->matchesRange($pump, $q, $h, 0.0)) {
                $exact[] = $pump;
                continue;
            }

            if ($this->matchesRange($pump, $q, $h, self::CLOSE_TOLERANCE)) {
                $close[] = $pump;
            }
        }

        $sort = static function (array $left, array $right) use ($q, $h): int {
            return self::distance($left, $q, $h) <=> self::distance($right, $q, $h);
        };
        usort($exact, $sort);
        usort($close, $sort);

        return [
            'designPoint' => ['q' => $q, 'h' => $h],
            'exact' => $exact,
            'close' => $close,
        ];
    }

    /** @param array<string, mixed> $pump */
    private function passesHardFilters(array $pump, array $criteria): bool
    {
        if (($pump['selectable'] ?? true) !== true) {
            return false;
        }

        $rpm = $criteria['rpm'] ?? null;
        if ($rpm !== null && (int)($pump['rpm'] ?? 0) !== $rpm) {
            return false;
        }

        $powerMax = $criteria['powerMax'] ?? null;
        if (
            $powerMax !== null
            && isset($pump['power_max'])
            && (float)$pump['power_max'] > $powerMax
        ) {
            return false;
        }

        $dn = $criteria['dn'] ?? null;
        if ($dn !== null && (int)($pump['dn_in'] ?? 0) !== $dn) {
            return false;
        }

        $brands = array_values(array_filter((array)($criteria['brands'] ?? []), 'is_string'));
        if ($brands !== [] && !in_array((string)($pump['brand'] ?? ''), $brands, true)) {
            return false;
        }

        return !($criteria['inStockOnly'] ?? false) || ($pump['in_stock'] ?? false) === true;
    }

    /** @param array<string, mixed> $pump */
    private function matchesRange(array $pump, float $q, float $h, float $tolerance): bool
    {
        $qMin = (float)($pump['q_min'] ?? 0) * (1 - $tolerance);
        $qMax = (float)($pump['q_max'] ?? 0) * (1 + $tolerance);
        $hMin = (float)($pump['h_min'] ?? 0) * (1 - $tolerance);
        $hMax = (float)($pump['h_max'] ?? 0) * (1 + $tolerance);

        return $q >= $qMin && $q <= $qMax && $h >= $hMin && $h <= $hMax;
    }

    /** @param array<string, mixed> $pump */
    private static function distance(array $pump, float $q, float $h): float
    {
        $qCenter = ((float)$pump['q_min'] + (float)$pump['q_max']) / 2;
        $hCenter = ((float)$pump['h_min'] + (float)$pump['h_max']) / 2;
        $qScale = max((float)$pump['q_max'] - (float)$pump['q_min'], 1.0);
        $hScale = max((float)$pump['h_max'] - (float)$pump['h_min'], 1.0);

        return (($q - $qCenter) / $qScale) ** 2 + (($h - $hCenter) / $hScale) ** 2;
    }
}
