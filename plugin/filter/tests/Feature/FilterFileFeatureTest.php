<?php

declare(strict_types=1);

namespace Tests\Filter\Feature;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Common\Attribute\AssertMethod;
use Testo\Core\Context\TestResult;
use Testo\Filter\FilterPlugin;
use Testo\Filter\Internal\AddressTree;
use Testo\Filter\Internal\FilterInterceptor;
use Testo\Test;
use Testo\Testing\Attribute\TestingSuite;
use Testo\Testing\Helper\TestRunner;
use Tests\Filter\Unit\Fixture\GroupedTestClass;
use Tests\Filter\Unit\Fixture\OtherGroupedTestClass;

/**
 * End-to-end checks for the `--filter-file` option, emulated via {@see TestingSuite::$options}.
 *
 * `Fixture/addresses.txt` lists {@see GroupedTestClass::slowTest()} and
 * {@see OtherGroupedTestClass::apiTest()}, without files.
 */
#[Test]
#[Covers(FilterPlugin::class)]
#[Covers(FilterInterceptor::class)]
#[Covers(AddressTree::class)]
final class FilterFileFeatureTest
{
    #[TestingSuite(
        path: __DIR__ . '/../Unit/Fixture/GroupedTestClass.php',
        options: ['filter-file' => __DIR__ . '/Fixture/addresses.txt'],
    )]
    public function runsOnlyTheListedTests(): void
    {
        Assert::instanceOf(TestRunner::runTest([GroupedTestClass::class, 'slowTest']), TestResult::class);
        Assert::instanceOf(TestRunner::runTest([OtherGroupedTestClass::class, 'apiTest']), TestResult::class);
        $this->assertDidNotRun([GroupedTestClass::class, 'dbTest']);
        $this->assertDidNotRun([OtherGroupedTestClass::class, 'ungrouped']);
    }

    #[TestingSuite(
        path: __DIR__ . '/../Unit/Fixture/GroupedTestClass.php',
        options: ['filter-file' => __DIR__ . '/Fixture/addresses.txt', 'filter' => ['dbTest']],
    )]
    public function joinsTheFilterOptionByOr(): void
    {
        Assert::instanceOf(TestRunner::runTest([GroupedTestClass::class, 'dbTest']), TestResult::class);
        Assert::instanceOf(TestRunner::runTest([GroupedTestClass::class, 'slowTest']), TestResult::class);
        Assert::instanceOf(TestRunner::runTest([OtherGroupedTestClass::class, 'apiTest']), TestResult::class);
        $this->assertDidNotRun([GroupedTestClass::class, 'plainTest']);
    }

    #[TestingSuite(
        path: __DIR__ . '/../Unit/Fixture/GroupedTestClass.php',
        options: ['filter-file' => __DIR__ . '/Fixture/addresses.txt', 'group' => ['api']],
    )]
    public function narrowsWithGroupsByAnd(): void
    {
        Assert::instanceOf(TestRunner::runTest([OtherGroupedTestClass::class, 'apiTest']), TestResult::class);
        $this->assertDidNotRun([GroupedTestClass::class, 'slowTest']);
    }

    /**
     * {@see TestRunner::runTest()} throws when the requested test is absent from the run,
     * i.e. it was filtered out. Any throwable counts.
     *
     * @param array{class-string, non-empty-string} $test
     */
    #[AssertMethod]
    private function assertDidNotRun(array $test): void
    {
        try {
            TestRunner::runTest($test);
        } catch (\Throwable) {
            Assert::true(true);
            return;
        }

        Assert::true(false, "Test `{$test[0]}::{$test[1]}` should have been filtered out but it ran.");
    }
}
