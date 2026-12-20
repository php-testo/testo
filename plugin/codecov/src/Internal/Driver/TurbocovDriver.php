<?php

declare(strict_types=1);

namespace Testo\Codecov\Internal\Driver;

use Testo\Application\Config\FinderConfig;
use Testo\Codecov\Config\CoverageLevel;
use Testo\Codecov\Internal\CoverageDriver;
use Testo\Codecov\Result\CoverageResult;

/**
 * turbocov-based coverage driver. Collects lines, and blocks as branches with unknown edges when
 * {@see branchModeEnabled()}.
 *
 * turbocov instruments only the files listed in the `turbocov.collect_paths` ini setting, at compile
 * time, so that setting bounds what can be reported; the source filter of the run narrows it further
 * in {@see collect()}.
 *
 * Left out of coverage: turbocov has one collection window per process, so a run measured by turbocov
 * loses whatever this driver runs after its own stop, and a test driving it resets the window of the run.
 *
 * @codeCoverageIgnore
 * @internal
 */
final readonly class TurbocovDriver implements CoverageDriver
{
    use NormalizePath;
    use PathFilter;

    /**
     * @param list<non-empty-string> $includes
     * @param list<non-empty-string> $excludes
     * @param bool $branches Whether {@see collect()} reports blocks as branches.
     */
    private function __construct(
        private array $includes = [],
        private array $excludes = [],
        private bool $branches = false,
    ) {}

    public static function create(FinderConfig $src): self
    {
        return new self(
            \array_map(self::normalizePath(...), $src->includes),
            \array_map(self::normalizePath(...), $src->excludes),
        );
    }

    /**
     * Returns why turbocov cannot collect the given sources in this process, or null when it can.
     *
     * Besides turbocov's own reasons (an unset `turbocov.collect_paths`, a conflicting extension), this
     * rejects a `collect_paths` that shares no path with the sources, which would report nothing.
     * A partial overlap is accepted: a list of changed files is a narrower `collect_paths` on purpose.
     *
     * @return non-empty-string|null
     */
    public static function unavailableReason(FinderConfig $src): ?string
    {
        try {
            \turbocov\ensure_can_collect();
        } catch (\turbocov\CannotCollectException $e) {
            return $e->getMessage();
        }

        $collect = self::collectPaths();
        if ($src->includes === [] || $collect === null) {
            return null;
        }

        foreach ($src->includes as $include) {
            $source = self::normalizePath($include);
            foreach ($collect as $path) {
                if (\str_starts_with($source, $path) || \str_starts_with($path, $source)) {
                    return null;
                }
            }
        }

        return \sprintf(
            'turbocov cannot collect coverage: turbocov.collect_paths (%s) contains none of the configured source paths.',
            \ini_get('turbocov.collect_paths'),
        );
    }

    /**
     * Whether turbocov records blocks. `turbocov.branches` is read once at PHP startup, so only
     * `php.ini` or `-d` can turn it on.
     */
    public static function branchModeEnabled(): bool
    {
        return \filter_var(\ini_get('turbocov.branches'), \FILTER_VALIDATE_BOOL)
            && \function_exists('turbocov\stop_with_branches');
    }

    #[\Override]
    public function withFilter(FinderConfig $filter): static
    {
        return new self(
            \array_map(self::normalizePath(...), $filter->includes),
            \array_map(self::normalizePath(...), $filter->excludes),
            $this->branches,
        );
    }

    /**
     * Branch and Path collect blocks as branches when turbocov runs in branch mode; Path has no
     * counterpart there and falls back to Branch. Without branch mode every level falls back to Line.
     */
    #[\Override]
    public function withLevel(CoverageLevel $level): static
    {
        return new self(
            $this->includes,
            $this->excludes,
            $level !== CoverageLevel::Line && self::branchModeEnabled(),
        );
    }

    #[\Override]
    public function start(): void
    {
        \turbocov\start();
    }

    #[\Override]
    public function collect(): CoverageResult
    {
        # Keyed by every instrumented file compiled or executed since the last stop, with the lines that ran.
        if ($this->branches) {
            ['lines' => $executed, 'branches' => $hitBranches] = \turbocov\stop_with_branches();
        } else {
            $executed = \turbocov\stop();
            $hitBranches = [];
        }

        $files = \array_keys($executed + $hitBranches);
        $this->includes === [] or $files = \array_values(\array_filter($files, $this->matchesFilter(...)));
        if ($files === []) {
            return CoverageResult::fromRawData([]);
        }

        $data = [];
        foreach (\turbocov\get_executable_lines($files) as $file => $lines) {
            $data[$file] = \array_replace($lines, $executed[$file] ?? []);
        }

        $this->branches and $data = self::withBranches($data, $hitBranches);

        return CoverageResult::fromRawData(UncountedLines::remove(PseudoFile::remove($data)));
    }

    #[\Override]
    public function clear(): void
    {
        $this->branches ? \turbocov\stop_with_branches() : \turbocov\stop();
    }

    /**
     * Turns line data into the branch format of {@see CoverageResult::fromRawData()}, with every block of
     * every function and null edges. A block is numbered by its position in the function's list.
     *
     * @param array<string, array<int, int>> $lines
     * @param array<string, array<string, array<int, int>>> $hit Executed blocks: file => function => number.
     * @return array<string, array{lines: array<int, int>, functions: array<string, array{branches: array<int, array<string, mixed>>, paths: list<never>}>}>
     */
    private static function withBranches(array $lines, array $hit): array
    {
        $blocks = \turbocov\get_executable_branches(\array_keys($lines));

        $data = [];
        foreach ($lines as $file => $fileLines) {
            $functions = [];
            foreach ($blocks[$file] ?? [] as $function => $ranges) {
                $branches = [];
                foreach ($ranges as $number => [$first, $last]) {
                    $branches[$number] = [
                        'op_start' => $number,
                        'op_end' => $number,
                        'line_start' => $first,
                        'line_end' => $last,
                        'hit' => isset($hit[$file][$function][$number]) ? 1 : 0,
                        'out' => null,
                        'out_hit' => null,
                    ];
                }
                $functions[$function] = ['branches' => $branches, 'paths' => []];
            }
            $data[$file] = ['lines' => $fileLines, 'functions' => $functions];
        }

        return $data;
    }

    /**
     * Resolves `turbocov.collect_paths`: a `:`-separated list, or `@` and a file with one path per line.
     *
     * @return list<non-empty-string>|null Null when the list file cannot be read.
     */
    private static function collectPaths(): ?array
    {
        $value = (string) \ini_get('turbocov.collect_paths');
        if (\str_starts_with($value, '@')) {
            $entries = @\file(\substr($value, 1), \FILE_IGNORE_NEW_LINES | \FILE_SKIP_EMPTY_LINES);
            if ($entries === false) {
                return null;
            }
        } else {
            $entries = \explode(':', $value);
        }

        $paths = [];
        foreach ($entries as $entry) {
            $real = \realpath(\trim($entry));
            $real === false or $paths[] = \is_dir($real) ? \rtrim($real, \DIRECTORY_SEPARATOR) . \DIRECTORY_SEPARATOR : $real;
        }

        return $paths;
    }
}
