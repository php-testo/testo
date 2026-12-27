<?php

declare(strict_types=1);

namespace Testo\Filter;

use Testo\Filter\Internal\FilterInterceptor;

/**
 * Data sets of one test selected by a filter: which providers, and which data sets within them.
 *
 * Used in filter format: `testName:providerIndex:datasetIndex`. The filter attaches it to the
 * test, and data provider interceptors ask {@see includes()} before running each data set.
 * Several selectors of one test, such as `method:0:1` and `method:0:3`, join with {@see union()}.
 *
 * Indices are 0-based and independent of dataset labels/names.
 * Dataset index is optional - null means run all datasets from provider.
 *
 * Examples:
 * - DataPointer(0, 1): Run provider #0, dataset #1 only
 * - DataPointer(2, null): Run provider #2, all datasets
 *
 * @see FilterInterceptor For usage in test filtering
 */
final readonly class DataPointer
{
    /**
     * Selected data sets per provider index: `true` for all of them, or a set of data set indices.
     *
     * @var array<int<0, max>, true|array<int<0, max>, true>>
     */
    private array $selection;

    /**
     * @param int<0, max> $provider The provider index. With several selectors joined, the first one.
     * @param int<0, max>|null $dataset The dataset index, or null to run all datasets from provider.
     *        With several selectors joined, the first one.
     * @param DataPointer ...$more Further selectors of the same test, joined with this one.
     */
    public function __construct(
        public int $provider,
        public ?int $dataset,
        self ...$more,
    ) {
        $selection = [$provider => $dataset === null ? true : [$dataset => true]];
        foreach ($more as $pointer) {
            foreach ($pointer->selection as $index => $datasets) {
                $current = $selection[$index] ?? [];
                $selection[$index] = $current === true || $datasets === true ? true : $current + $datasets;
            }
        }

        $this->selection = $selection;
    }

    /**
     * Pointer selecting everything either of the two selects.
     */
    public function union(self $other): self
    {
        return new self($this->provider, $this->dataset, $this, $other);
    }

    /**
     * Whether any data set of the provider is selected. Lets a caller skip a provider without
     * producing its data sets.
     *
     * @param int<0, max> $provider
     */
    public function includesProvider(int $provider): bool
    {
        return isset($this->selection[$provider]);
    }

    /**
     * @param int<0, max> $provider
     * @param int<0, max> $dataset
     */
    public function includes(int $provider, int $dataset): bool
    {
        $datasets = $this->selection[$provider] ?? [];

        return $datasets === true || isset($datasets[$dataset]);
    }
}
