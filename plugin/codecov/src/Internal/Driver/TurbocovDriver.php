<?php

declare(strict_types=1);

namespace Testo\Codecov\Internal\Driver;

use Testo\Application\Config\FinderConfig;
use Testo\Codecov\Config\CoverageLevel;
use Testo\Codecov\Internal\CoverageDriver;
use Testo\Codecov\Result\CoverageResult;

/**
 * turbocov-based coverage driver.
 *
 * turbocov instruments only the files listed in the `turbocov.collect_paths` ini setting, at compile
 * time, so that setting bounds what can be reported; the source filter of the run narrows it further
 * in {@see collect()}.
 *
 * @internal
 */
final readonly class TurbocovDriver implements CoverageDriver
{
    use NormalizePath;
    use PathFilter;

    /**
     * @param list<non-empty-string> $includes
     * @param list<non-empty-string> $excludes
     */
    private function __construct(
        private array $includes = [],
        private array $excludes = [],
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

    #[\Override]
    public function withFilter(FinderConfig $filter): static
    {
        return self::create($filter);
    }

    /**
     * turbocov only supports line coverage. Higher levels silently fall back to Line.
     */
    #[\Override]
    public function withLevel(CoverageLevel $level): static
    {
        return $this;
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
        $executed = \turbocov\stop();

        $files = \array_keys($executed);
        $this->includes === [] or $files = \array_values(\array_filter($files, $this->matchesFilter(...)));
        if ($files === []) {
            return CoverageResult::fromRawData([]);
        }

        $data = [];
        foreach (\turbocov\get_executable_lines($files) as $file => $lines) {
            $data[$file] = \array_replace($lines, $executed[$file] ?? []);
        }

        return CoverageResult::fromRawData(UncountedLines::remove(PseudoFile::remove($data)));
    }

    #[\Override]
    public function clear(): void
    {
        \turbocov\stop();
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
