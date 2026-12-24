<?php

declare(strict_types=1);

namespace Tests\Assert\Feature;

use Testo\Assert;
use Testo\Assert\CustomAssertion;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Assert\State\Assertion\ComparisonFailure;
use Testo\Assert\State\Expectation;
use Testo\Assert\State\Assertion\AssertionSuccess;
use Testo\Assert\TestState;
use Testo\Core\Value\Status;
use Testo\Test;
use Testo\Testing\Attribute\TestingSuite;
use Testo\Testing\Helper\TestRunner;
use Tests\Assert\Stub\CustomAssertions;
use Tests\Assert\Stub\DomainFailure;

#[Test]
#[TestingSuite(path: __DIR__ . '/../Stub')]
final class CustomAssertionsTest
{
    public function successRecordsThePublicCustomAssertion(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'success']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::instanceOf($state->history[0], AssertionSuccess::class);
        Assert::same($state->history[0]->getValue(), 'array(1)');
        Assert::same($state->history[0]->getAssertion(), 'is valid');
        Assert::same($state->history[0]->getContext(), 'domain check');
    }

    public function mixedBuiltInAndCustomHistoryPreservesOrder(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'mixedHistory']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 3);
        Assert::same($state->history[0]->getAssertion(), 'is the same');
        Assert::same($state->history[1]->getAssertion(), 'is custom');
        Assert::same($state->history[2]->getAssertion(), 'is exactly `true`');
    }

    public function uncaughtFailureUsesNormalFailurePath(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'uncaughtFailure']);
        Assert::same($result->status, Status::Failed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::same($state->history[0], $result->failure);
        Assert::same($state->history[0]->getAssertion(), 'is valid');
        Assert::same($state->history[0]->getContext(), 'domain check');
        Assert::same($state->history[0]->getFailReason(), 'invalid');
        Assert::same($state->history[0]->getFailDetails(), 'details');
        Assert::string($result->failure?->getMessage())
            ->contains('Failed assertion that `value` is valid: invalid.')
            ->contains('Meaning: domain check')
            ->contains("Details:\ndetails");
        Assert::true($result->failure?->getTrace() !== []);
    }

    public function caughtFailureIsRetainedAndTestPasses(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'caughtFailure']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::same($state->history[0], CustomAssertions::$caughtFailure);
        Assert::instanceOf($state->history[0], AssertionException::class);
    }

    public function uncaughtDomainFailureSubclassIsAcceptedAndPreserved(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'uncaughtDomainFailure']);
        Assert::same($result->status, Status::Failed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::same($state->history[0], $result->failure);
        Assert::instanceOf($state->history[0], DomainFailure::class);
        Assert::same($state->history[0]->getAssertion(), 'satisfies the domain rule');
        Assert::same($state->history[0]->getContext(), 'domain check');
        Assert::same($state->history[0]->getFailReason(), 'domain rule violated');
        Assert::same($state->history[0]->getFailDetails(), 'details');
    }

    public function expectedDomainFailureUsesNormalExpectationHandling(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'expectedDomainFailure']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 2);

        $domainFailure = null;
        $expectation = null;
        foreach ($state->history as $record) {
            $record instanceof DomainFailure and $domainFailure = $record;
            $record instanceof Expectation and $expectation = $record;
        }

        Assert::instanceOf($domainFailure, DomainFailure::class);
        Assert::same($domainFailure->getFailReason(), 'domain rule violated');
        Assert::instanceOf($expectation, Expectation::class);
    }

    public function expectedComparisonFailureUsesNormalExpectationHandling(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'expectedComparisonFailure']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 2);

        $comparisonFailure = null;
        $expectation = null;
        foreach ($state->history as $record) {
            $record instanceof ComparisonFailure and $comparisonFailure = $record;
            $record instanceof Expectation and $expectation = $record;
        }

        Assert::instanceOf($comparisonFailure, ComparisonFailure::class);
        Assert::same($comparisonFailure->expected, 'expected');
        Assert::same($comparisonFailure->actual, 'actual');
        Assert::instanceOf($expectation, Expectation::class);
    }

    public function uncaughtFailFailureUsesNormalFailurePath(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'uncaughtFailFailure']);
        Assert::same($result->status, Status::Failed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::same($state->history[0], $result->failure);
        Assert::instanceOf($state->history[0], AssertionException::class);
        Assert::same($state->history[0]::class, AssertionException::class);
        Assert::same($state->history[0]->getValue(), 'array(1)');
        Assert::same($state->history[0]->getAssertion(), 'is valid');
        Assert::same($state->history[0]->getContext(), 'domain check');
        Assert::same($state->history[0]->getFailReason(), 'invalid');
        Assert::same($state->history[0]->getFailDetails(), 'details');
        Assert::string($result->failure?->getMessage())
            ->contains('Failed assertion that `array(1)` is valid: invalid.')
            ->contains('Meaning: domain check')
            ->contains("Details:\ndetails");
        Assert::true($result->failure?->getTrace() !== []);
    }

    public function caughtFailFailureIsRetainedAndTestPasses(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'caughtFailFailure']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::same($state->history[0], CustomAssertions::$caughtFailFailure);
        Assert::instanceOf($state->history[0], AssertionException::class);
        Assert::same($state->history[0]->getFailReason(), 'invalid');
    }

    public function expectedFailFailureUsesNormalExpectationHandling(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'expectedFailFailure']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 2);

        $failFailure = null;
        $expectation = null;
        foreach ($state->history as $record) {
            $record instanceof AssertionException and $failFailure = $record;
            $record instanceof Expectation and $expectation = $record;
        }

        Assert::instanceOf($failFailure, AssertionException::class);
        Assert::same($failFailure::class, AssertionException::class);
        Assert::same($failFailure->getAssertion(), 'is valid');
        Assert::same($failFailure->getFailReason(), 'invalid');
        Assert::instanceOf($expectation, Expectation::class);
    }

    public function emptySuccessDescriptionIsRejected(): void
    {
        $this->assertRejectedInput('emptySuccessDescriptionIsRejected');
    }

    public function emptyFailDescriptionIsRejected(): void
    {
        $this->assertRejectedInput('emptyFailDescriptionIsRejected');
    }

    public function emptyAssertionExceptionDescriptionIsRejected(): void
    {
        $this->assertRejectedInput('emptyAssertionExceptionDescriptionIsRejected');
    }

    public function unsupportedThrowableIsRejected(): void
    {
        $this->assertRejectedInput('unsupportedThrowableIsRejected');
    }

    public function emptyCustomAssertionDescriptionIsRejected(): void
    {
        $this->assertRejectedInput('emptyCustomAssertionDescriptionIsRejected');
    }

    public function validSuccessAfterValidationIsRecorded(): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, 'validSuccessAfterValidation']);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::instanceOf($state->history[0], AssertionSuccess::class);
        Assert::same($state->history[0]->getAssertion(), 'after validation');
    }

    public function assertFacadeNoLongerExposesCustomAssertionMethods(): void
    {
        Assert::false(\method_exists(Assert::class, 'success'));
        Assert::false(\method_exists(Assert::class, 'failure'));
        Assert::true(\method_exists(Assert::class, 'fail'));
        Assert::true(\method_exists(CustomAssertion::class, 'success'));
        Assert::true(\method_exists(CustomAssertion::class, 'fail'));
        Assert::true(\method_exists(CustomAssertion::class, 'failure'));
    }

    private function assertRejectedInput(string $fixture): void
    {
        $result = TestRunner::runTest([CustomAssertions::class, $fixture]);
        Assert::same($result->status, Status::Passed);
        $state = $result->getAttribute(TestState::class);
        Assert::instanceOf($state, TestState::class);
        Assert::count($state->history, 1);
        Assert::instanceOf($state->history[0], Expectation::class);
    }

    public static bool $outsideStateIsSafe = false;
    public static string $outsideStateProblem = '';

    public function outsideActiveStateKeepsExplicitBoundary(): void
    {
        Assert::same(self::$outsideStateProblem, '');
        Assert::true(self::$outsideStateIsSafe);
    }

}

/**
 * Runs at class-load time, i.e. outside any active Testo test state.
 */
CustomAssertionsTest::$outsideStateIsSafe = (static function (): bool {
    try {
        // Success is a silent no-op without an active collector.
        CustomAssertion::success('value', 'outside');

        // failure() still throws the given record.
        $failure = new AssertionException('value', 'fails', '', 'reason', '');
        try {
            CustomAssertion::failure($failure);
        } catch (AssertionException $actual) {
            if ($actual !== $failure) {
                CustomAssertionsTest::$outsideStateProblem = 'failure() did not rethrow the same record';
                return false;
            }
        }

        // fail() still builds and throws a canonical record.
        try {
            CustomAssertion::fail('value', 'is valid', 'invalid');
        } catch (AssertionException $actual) {
            if ($actual::class !== AssertionException::class) {
                CustomAssertionsTest::$outsideStateProblem = 'fail() threw ' . $actual::class;
                return false;
            }
            if ($actual->getAssertion() !== 'is valid' || $actual->getFailReason() !== 'invalid') {
                CustomAssertionsTest::$outsideStateProblem = 'fail() did not preserve assertion fields';
                return false;
            }
            return true;
        }

        CustomAssertionsTest::$outsideStateProblem = 'fail() did not throw';
        return false;
    } catch (\Throwable $e) {
        CustomAssertionsTest::$outsideStateProblem = $e::class . ': ' . $e->getMessage();
        return false;
    }
})();
