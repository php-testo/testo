<?php

declare(strict_types=1);

namespace Testo\Codecov\Internal;

use Testo\Codecov\Result\BranchCoverage;
use Testo\Codecov\Result\FileCoverage;

/**
 * Reduces {@see FileCoverage::$functions} branch data into the shapes report writers need:
 * a file-level branch count and a per-line map of branch decision points.
 *
 * A branch with known edges counts by its outgoing edges; a branch with unknown edges
 * ({@see BranchCoverage::$outHit} is null) counts as one block, covered when executed.
 *
 * @internal
 */
final class BranchCoverageAggregator
{
    private function __construct() {}

    /**
     * Counts outgoing edges of every branch in the file, including single-edge linear jumps,
     * plus every block with unknown edges.
     *
     * @return array{int<0, max>, int<0, max>} [total, covered]
     */
    public static function countBranches(FileCoverage $fileCoverage): array
    {
        [$total, $covered] = self::countBlocks($fileCoverage);

        foreach ($fileCoverage->functions as $function) {
            foreach ($function->branches as $branch) {
                if ($branch->outHit === null) {
                    continue;
                }

                $total += \count($branch->outHit);
                $covered += \count(\array_filter($branch->outHit));
            }
        }

        return [$total, $covered];
    }

    /**
     * Counts branches with unknown edges, one per block.
     *
     * @return array{int<0, max>, int<0, max>} [total blocks, executed blocks]
     */
    public static function countBlocks(FileCoverage $fileCoverage): array
    {
        $total = 0;
        $covered = 0;

        foreach ($fileCoverage->functions as $function) {
            foreach ($function->branches as $branch) {
                if ($branch->outHit !== null) {
                    continue;
                }

                $total++;
                $branch->hit and $covered++;
            }
        }

        return [$total, $covered];
    }

    /**
     * Maps line number to [total edges, covered edges] for branch decision points only:
     * a branch with a single outgoing edge is a linear jump, not a decision, and a block with
     * unknown edges tells nothing about the decision it ends.
     * Branches starting on the same line are summed.
     *
     * @return array<int, array{int<0, max>, int<0, max>}>
     */
    public static function buildLineBranchMap(FileCoverage $fileCoverage): array
    {
        $map = [];

        foreach ($fileCoverage->functions as $function) {
            foreach ($function->branches as $branch) {
                if ($branch->out === null || $branch->outHit === null || \count($branch->out) < 2) {
                    continue;
                }

                $line = $branch->lineStart;
                $total = \count($branch->outHit);
                $covered = \count(\array_filter($branch->outHit));

                $map[$line] ??= [0, 0];

                $map[$line][0] += $total;
                $map[$line][1] += $covered;
            }
        }

        return $map;
    }
}
