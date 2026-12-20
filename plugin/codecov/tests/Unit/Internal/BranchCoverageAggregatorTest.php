<?php

declare(strict_types=1);

namespace Tests\Codecov\Unit\Internal;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Codecov\Internal\BranchCoverageAggregator;
use Testo\Codecov\Result\BranchCoverage;
use Testo\Codecov\Result\FileCoverage;
use Testo\Codecov\Result\FunctionCoverage;
use Testo\Test;

#[Test]
#[Covers(BranchCoverageAggregator::class)]
final class BranchCoverageAggregatorTest
{
    public function blocksWithUnknownEdgesCountOnceEach(): void
    {
        $file = self::file(
            self::block(0, 5, 5, hit: true),
            self::block(1, 6, 6, hit: false),
            self::block(2, 8, 8, hit: true),
        );

        Assert::same(BranchCoverageAggregator::countBranches($file), [3, 2]);
        Assert::same(BranchCoverageAggregator::countBlocks($file), [3, 2]);
    }

    public function blocksWithUnknownEdgesStayOffTheLineMap(): void
    {
        $file = self::file(self::block(0, 5, 5, hit: true), self::block(1, 5, 6, hit: false));

        Assert::same(BranchCoverageAggregator::buildLineBranchMap($file), []);
    }

    /**
     * Xdebug data: a decision, a linear jump and an exit block, whose empty `out` adds nothing.
     */
    public function branchesWithEdgesCountByEdges(): void
    {
        $file = self::file(
            new BranchCoverage(0, 3, 5, 5, hit: true, out: [4, 7], outHit: [true, false]),
            new BranchCoverage(4, 6, 6, 6, hit: true, out: [9], outHit: [true]),
            new BranchCoverage(7, 8, 7, 7, hit: false, out: [], outHit: []),
        );

        Assert::same(BranchCoverageAggregator::countBranches($file), [3, 2]);
        Assert::same(BranchCoverageAggregator::countBlocks($file), [0, 0]);
        Assert::same(BranchCoverageAggregator::buildLineBranchMap($file), [5 => [2, 1]]);
    }

    public function edgesAndBlocksAddUp(): void
    {
        $file = new FileCoverage('/src/Foo.php', [], [
            'Foo->bar' => new FunctionCoverage('Foo->bar', [
                0 => new BranchCoverage(0, 3, 5, 5, hit: true, out: [4, 7], outHit: [true, false]),
            ], []),
            'Foo::baz' => new FunctionCoverage('Foo::baz', [0 => self::block(0, 9, 9, hit: false)], []),
        ]);

        Assert::same(BranchCoverageAggregator::countBranches($file), [3, 1]);
        Assert::same(BranchCoverageAggregator::buildLineBranchMap($file), [5 => [2, 1]]);
    }

    /**
     * @param int<0, max> $number
     * @param int<1, max> $first
     * @param int<1, max> $last
     */
    private static function block(int $number, int $first, int $last, bool $hit): BranchCoverage
    {
        return new BranchCoverage($number, $number, $first, $last, $hit, out: null, outHit: null);
    }

    private static function file(BranchCoverage ...$branches): FileCoverage
    {
        return new FileCoverage('/src/Foo.php', [], [
            'Foo::bar' => new FunctionCoverage('Foo::bar', \array_values($branches), []),
        ]);
    }
}
