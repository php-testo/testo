<?php

declare(strict_types=1);

namespace Tests\Codecov\Unit\Driver;

use Testo\Application\Config\FinderConfig;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Codecov\Internal\Driver\TurbocovDriver;
use Testo\Codecov\Result\CoverageResult;
use Testo\Codecov\Result\LineStatus;
use Testo\Core\Exception\SkipTest;
use Testo\Test;
use Tests\Codecov\Fixture\Turbocov\Sign;

/**
 * Needs turbocov loaded with `turbocov.collect_paths` covering the fixture directory.
 */
#[Test]
#[Covers(TurbocovDriver::class)]
final class TurbocovDriverTest
{
    public function collectReportsExecutedAndSkippedLines(): void
    {
        $driver = $this->driver();

        $driver->start();
        Sign::of(1);
        $result = $driver->collect();

        Assert::same(self::status($result, 'if ($value < 0) {'), LineStatus::Executed);
        Assert::same(self::status($result, "return 'negative';"), LineStatus::NotExecuted);
        Assert::same(self::status($result, "return 'positive';"), LineStatus::Executed);
    }

    public function collectDropsExcludedFiles(): void
    {
        $driver = $this->driver([self::fixtureFile()]);

        $driver->start();
        Sign::of(1);
        $result = $driver->collect();

        Assert::array($result->files)->doesNotHaveKeys(self::fixtureFile());
    }

    public function clearDiscardsCollectedLines(): void
    {
        $driver = $this->driver();
        Sign::of(-1);

        $driver->start();
        Sign::of(-1);
        $driver->clear();
        $driver->start();
        $result = $driver->collect();

        Assert::array($result->files)->doesNotHaveKeys(self::fixtureFile());
    }

    public function sourcesOutsideCollectPathsAreRejected(): void
    {
        $this->driver();

        $reason = TurbocovDriver::unavailableReason(new FinderConfig([self::repositoryRoot() . '/tests']));

        Assert::string((string) $reason)->contains('contains none of the configured source paths');
    }

    public function sourcesEnclosingCollectPathsAreAccepted(): void
    {
        $this->driver();

        Assert::null(TurbocovDriver::unavailableReason(new FinderConfig([self::repositoryRoot()])));
    }

    /**
     * @param list<non-empty-string> $excludes
     */
    private function driver(array $excludes = []): TurbocovDriver
    {
        \extension_loaded('turbocov') or throw new SkipTest('turbocov is not loaded');
        $src = new FinderConfig([self::fixtureDir()], $excludes);
        $reason = TurbocovDriver::unavailableReason($src);
        $reason === null or throw new SkipTest($reason);

        return TurbocovDriver::create($src);
    }

    private static function repositoryRoot(): string
    {
        return \dirname(__DIR__, 5);
    }

    private static function status(CoverageResult $result, string $code): ?LineStatus
    {
        $line = \array_search($code, \array_map(\trim(...), \file(self::fixtureFile())), true) + 1;

        return $result->files[self::fixtureFile()]->lines[$line]->status ?? null;
    }

    private static function fixtureDir(): string
    {
        return \dirname(__DIR__, 2) . '/Fixture/Turbocov';
    }

    private static function fixtureFile(): string
    {
        return (string) \realpath(self::fixtureDir() . '/Sign.php');
    }
}
