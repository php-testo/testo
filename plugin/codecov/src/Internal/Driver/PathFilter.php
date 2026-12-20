<?php

declare(strict_types=1);

namespace Testo\Codecov\Internal\Driver;

/**
 * File-level filtering for drivers that report every file they instrument and leave the source
 * filter to the caller.
 *
 * Expects `list<non-empty-string> $includes` and `$excludes` built with {@see NormalizePath}.
 *
 * Left out of coverage with {@see TurbocovDriver}, the driver it runs in.
 *
 * @codeCoverageIgnore
 * @internal
 */
trait PathFilter
{
    private function matchesFilter(string $file): bool
    {
        $included = false;
        foreach ($this->includes as $path) {
            if (\str_starts_with($file, $path)) {
                $included = true;
                break;
            }
        }

        if (!$included) {
            return false;
        }

        foreach ($this->excludes as $path) {
            if (\str_starts_with($file, $path)) {
                return false;
            }
        }

        return true;
    }
}
