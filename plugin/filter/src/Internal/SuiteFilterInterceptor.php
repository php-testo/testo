<?php

declare(strict_types=1);

namespace Testo\Filter\Internal;

use Internal\Container\Attribute\ScopeShared;
use Internal\Path;
use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\FinderConfig;
use Testo\Filter;
use Testo\Pipeline\Attribute\InterceptorOptions;
use Testo\Pipeline\Middleware\SuiteLocatorInterceptor;
use Testo\Pipeline\Policy\ConflictPolicy;

/**
 * Filters test suites by name (`--suite`) and by location (`--path`, and the files of test addresses).
 *
 * Suites whose name is not selected are dropped. With a path filter, each suite keeps only the
 * include roots touching the filtered paths, narrowed down to them; a suite left without include
 * roots is dropped. Test addresses narrow the same way when every one of them names a file and no
 * name pattern is given: a pattern selects by OR and may match outside those files.
 *
 * @internal
 * @psalm-internal Testo\Filter
 */
#[InterceptorOptions(order: InterceptorOptions::ORDER_FILTER, onConflict: ConflictPolicy::First)]
#[ScopeShared]
final readonly class SuiteFilterInterceptor implements SuiteLocatorInterceptor
{
    /**
     * Files of the test addresses to narrow suites to, or null to leave them be.
     *
     * @var list<Path>|null
     */
    private ?array $addressFiles;

    public function __construct(
        private Filter $filter,
    ) {
        $this->addressFiles = $filter->names === []
            ? (new AddressTree($filter->addresses))->files()
            : null;
    }

    #[\Override]
    public function locateTestSuites(ApplicationConfig $config, callable $next): array
    {
        $suites = $next($config);
        if ($this->filter->suites === [] && $this->filter->paths === [] && $this->addressFiles === null) {
            return $suites;
        }

        $result = [];
        foreach ($suites as $suite) {
            if ($this->filter->suites !== [] && !\in_array($suite->name, $this->filter->suites, true)) {
                continue;
            }

            if ($this->filter->paths === [] && $this->addressFiles === null) {
                $result[] = $suite;
                continue;
            }

            $includes = $suite->location->includes;
            $this->filter->paths === [] or $includes = self::narrowIncludes($includes, $this->filter->paths);
            $this->addressFiles === null or $includes = self::narrowIncludes($includes, $this->addressFiles);

            $includes === [] or $result[] = $suite->with(
                location: new FinderConfig($includes, $suite->location->excludes),
            );
        }

        return $result;
    }

    /**
     * Intersect include roots with the path filter: a filtered path inside a root replaces the root,
     * a root inside a filtered path stays as is, a root touching no filtered path is dropped.
     *
     * @param Path[] $includes
     * @param list<Path> $paths
     * @return list<Path>
     */
    private static function narrowIncludes(array $includes, array $paths): array
    {
        $result = [];
        foreach ($includes as $include) {
            foreach ($paths as $path) {
                $match = match (true) {
                    $path->isWithin($include) => $path,
                    $include->isWithin($path) => $include,
                    default => null,
                };
                $match === null or $result[(string) $match] = $match;
            }
        }

        return \array_values($result);
    }
}
