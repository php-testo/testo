<?php

declare(strict_types=1);

namespace Testo\Filter;

use Internal\Container\Container;
use Testo\Common\PluginConfigurator;
use Testo\Filter;
use Testo\Filter\Internal\FilterInput;
use Testo\Filter\Internal\FilterInterceptor;
use Testo\Filter\Internal\SuiteFilterInterceptor;
use Testo\Pipeline\InterceptorProvider;

/**
 * Expose filtering functionality.
 *
 * @api
 */
final readonly class FilterPlugin implements PluginConfigurator
{
    #[\Override]
    public function configure(Container $container): void
    {
        $container->get(InterceptorProvider::class)->addInterceptor(FilterInterceptor::class);
        $container->get(InterceptorProvider::class)->addInterceptor(SuiteFilterInterceptor::class);

        $container->bind(Filter::class, static function (FilterInput $scope): Filter {
            [$types, $notTypes] = self::splitInclusionExclusion($scope->type);
            [$groups, $excludeGroups] = self::splitInclusionExclusion($scope->group);

            return new Filter(
                suites: $scope->suite,
                names: $scope->filter,
                paths: $scope->path,
                type: $types,
                notType: $notTypes,
                groups: $groups,
                excludeGroups: $excludeGroups,
                addresses: $scope->filterFile === null ? [] : self::readAddresses($scope->filterFile),
            );
        });
    }

    /**
     * Test addresses listed in a file, one per line; blank lines are skipped.
     *
     * @param string $file Path relative to the working directory, or absolute.
     * @return list<non-empty-string>
     *
     * @throws \RuntimeException When the file cannot be read.
     */
    private static function readAddresses(string $file): array
    {
        $lines = \is_file($file) ? \file($file, \FILE_IGNORE_NEW_LINES) : false;
        $lines === false and throw new \RuntimeException("Cannot read the filter file `{$file}`.");

        $addresses = [];
        foreach ($lines as $line) {
            $line = \trim($line);
            $line === '' or $addresses[] = $line;
        }

        return $addresses;
    }

    /**
     * Split raw filter values into include and exclude sets by the leading `!` marker.
     * A lone `!` (empty name after stripping) is ignored.
     *
     * @param non-empty-string[] $values
     * @return array{list<non-empty-string>, list<non-empty-string>} Tuple of [include, exclude].
     */
    private static function splitInclusionExclusion(array $values): array
    {
        $include = $exclude = [];
        foreach ($values as $value) {
            if (!\str_starts_with($value, '!')) {
                $include[] = $value;
                continue;
            }

            $name = \substr($value, 1);
            $name === '' or $exclude[] = $name;
        }

        return [$include, $exclude];
    }
}
