<?php

declare(strict_types=1);

namespace Tests\Filter\Unit\Internal;

use Internal\Path;
use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\FinderConfig;
use Testo\Application\Config\SuiteConfig;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Filter;
use Testo\Filter\Internal\SuiteFilterInterceptor;
use Testo\Test;

#[Test]
#[Covers(SuiteFilterInterceptor::class)]
final class SuiteFilterInterceptorTest
{
    private const ROOT = __DIR__ . '/../Fixture/Suite';

    public function passesEverySuiteWithoutFilters(): void
    {
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(), $config);

        Assert::same($suites, $config->suites);
    }

    public function dropsSuitesNotSelectedByName(): void
    {
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(suites: ['beta']), $config);

        Assert::same(self::names($suites), ['beta']);
    }

    /**
     * A filtered path inside an include root replaces that root, so the scan starts right there.
     */
    public function narrowsIncludeRootToFilteredPathInsideIt(): void
    {
        $alpha = self::ROOT . '/Alpha';

        $suites = self::locate(new Filter(paths: [$alpha]), self::config(['all' => self::ROOT]));

        Assert::same(self::names($suites), ['all']);
        Assert::same(self::includes($suites[0]), [self::absolute($alpha)]);
    }

    /**
     * An include root inside a filtered path is already narrow enough and stays as is.
     */
    public function keepsIncludeRootInsideFilteredPath(): void
    {
        $alpha = self::ROOT . '/Alpha';

        $suites = self::locate(new Filter(paths: [self::ROOT]), self::config(['alpha' => $alpha]));

        Assert::same(self::includes($suites[0]), [self::absolute($alpha)]);
    }

    /**
     * Roots are judged one by one: of two roots in a suite, the one touching no filtered path is
     * dropped while the other is narrowed, and the suite survives with the narrowed root only.
     */
    public function narrowsRootsIndependentlyWithinOneSuite(): void
    {
        $alphaFile = self::ROOT . '/Alpha/AlphaTest.php';
        $config = new ApplicationConfig(suites: [
            new SuiteConfig('both', [self::ROOT . '/Alpha', self::ROOT . '/Beta']),
        ]);

        $suites = self::locate(new Filter(paths: [$alphaFile]), $config);

        Assert::same(self::names($suites), ['both']);
        Assert::same(self::includes($suites[0]), [self::absolute($alphaFile)]);
    }

    public function keepsSuiteExcludesWhenNarrowing(): void
    {
        $config = new ApplicationConfig(suites: [
            new SuiteConfig('all', new FinderConfig(include: [self::ROOT], exclude: [self::ROOT . '/Beta'])),
        ]);

        $suites = self::locate(new Filter(paths: [self::ROOT . '/Alpha']), $config);

        Assert::same(
            \array_map(strval(...), $suites[0]->location->excludes),
            [self::absolute(self::ROOT . '/Beta')],
        );
    }

    /**
     * A prefix that is not a whole path segment is not containment: `Alp` does not select `Alpha`.
     */
    public function segmentPrefixIsNotContainment(): void
    {
        $suites = self::locate(new Filter(paths: [self::ROOT . '/Alp']), self::config(['alpha' => self::ROOT . '/Alpha']));

        Assert::same($suites, []);
    }

    public function dropsSuiteWhoseRootsTouchNoFilteredPath(): void
    {
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(paths: [self::ROOT . '/Beta']), $config);

        Assert::same(self::names($suites), ['beta']);
    }

    /**
     * @return list<SuiteConfig>
     */
    public function narrowsSuitesToTheFilesOfTestAddresses(): void
    {
        $alphaFile = self::ROOT . '/Alpha/AlphaTest.php';
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(addresses: ["php_qn://{$alphaFile}::\\Ns\\AlphaTest::foo"]), $config);

        Assert::same(self::names($suites), ['alpha']);
        Assert::same(self::includes($suites[0]), [self::absolute($alphaFile)]);
    }

    public function narrowsByPathAndAddressFilesTogether(): void
    {
        $config = self::config(['all' => self::ROOT]);

        $suites = self::locate(new Filter(
            paths: [self::ROOT . '/Beta'],
            addresses: ['file://' . self::ROOT . '/Alpha/AlphaTest.php'],
        ), $config);

        Assert::same($suites, []);
    }

    public function addressWithoutFileLeavesSuitesWhole(): void
    {
        $alphaFile = self::ROOT . '/Alpha/AlphaTest.php';
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(addresses: ["{$alphaFile}::\\Ns\\AlphaTest", '\Ns\BetaTest']), $config);

        Assert::same($suites, $config->suites);
    }

    /**
     * A name pattern joins the addresses by OR and may match a test outside their files.
     */
    public function namePatternLeavesSuitesWhole(): void
    {
        $config = self::config(['alpha' => self::ROOT . '/Alpha', 'beta' => self::ROOT . '/Beta']);

        $suites = self::locate(new Filter(
            names: ['BetaTest'],
            addresses: ['file://' . self::ROOT . '/Alpha/AlphaTest.php'],
        ), $config);

        Assert::same($suites, $config->suites);
    }

    private static function locate(Filter $filter, ApplicationConfig $config): array
    {
        return (new SuiteFilterInterceptor($filter))->locateTestSuites(
            $config,
            static fn(ApplicationConfig $c): array => $c->suites,
        );
    }

    /**
     * @param non-empty-array<non-empty-string, string> $suites Suite name to its include root.
     */
    private static function config(array $suites): ApplicationConfig
    {
        $configs = [];
        foreach ($suites as $name => $include) {
            $configs[] = new SuiteConfig($name, [$include]);
        }

        return new ApplicationConfig(suites: $configs);
    }

    /**
     * @param list<SuiteConfig> $suites
     * @return list<string>
     */
    private static function names(array $suites): array
    {
        return \array_map(static fn(SuiteConfig $s): string => $s->name, $suites);
    }

    /**
     * @return list<string>
     */
    private static function includes(SuiteConfig $suite): array
    {
        return \array_map(strval(...), $suite->location->includes);
    }

    private static function absolute(string $path): string
    {
        return (string) Path::create($path)->absolute();
    }
}
