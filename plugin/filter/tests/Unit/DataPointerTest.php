<?php

declare(strict_types=1);

namespace Tests\Filter\Unit;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Filter\DataPointer;
use Testo\Test;

#[Test]
#[Covers(DataPointer::class)]
final class DataPointerTest
{
    public function selectsOneDataSet(): void
    {
        $pointer = new DataPointer(1, 2);

        Assert::true($pointer->includes(1, 2));
        Assert::false($pointer->includes(1, 0));
        Assert::false($pointer->includes(0, 2));
        Assert::true($pointer->includesProvider(1));
        Assert::false($pointer->includesProvider(0));
    }

    public function withoutDataSetSelectsTheWholeProvider(): void
    {
        $pointer = new DataPointer(1, null);

        Assert::true($pointer->includes(1, 0));
        Assert::true($pointer->includes(1, 7));
        Assert::false($pointer->includes(2, 0));
    }

    public function unionSelectsTheDataSetsOfBoth(): void
    {
        $pointer = (new DataPointer(0, 1))->union(new DataPointer(0, 3))->union(new DataPointer(2, 0));

        Assert::true($pointer->includes(0, 1));
        Assert::true($pointer->includes(0, 3));
        Assert::true($pointer->includes(2, 0));
        Assert::false($pointer->includes(0, 2));
        Assert::false($pointer->includesProvider(1));
    }

    public function wholeProviderAbsorbsItsDataSets(): void
    {
        $pointer = (new DataPointer(0, 1))->union(new DataPointer(0, null))->union(new DataPointer(0, 3));

        Assert::true($pointer->includes(0, 5));
    }

    public function unionKeepsTheFirstSelectorInTheFields(): void
    {
        $pointer = (new DataPointer(3, 4))->union(new DataPointer(0, null));

        Assert::same($pointer->provider, 3);
        Assert::same($pointer->dataset, 4);
    }
}
