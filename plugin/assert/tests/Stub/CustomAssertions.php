<?php

declare(strict_types=1);

namespace Tests\Assert\Stub;

use Testo\Assert\CustomAssertion;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Assert\State\Assertion\ComparisonFailure;
use Testo\Assert;
use Testo\Expect;
use Testo\Test;

final class EmptyAssertionDescription extends AssertionException
{
    #[\Override]
    public function getAssertion(): string
    {
        return '';
    }
}

/**
 * Custom domain-specific assertion failure: a user-defined subclass of the canonical record.
 */
final class DomainFailure extends AssertionException
{
}

final class CustomAssertions
{
    public static ?AssertionException $caughtFailure = null;
    public static ?AssertionException $caughtFailFailure = null;

    #[Test]
    public function success(): void
    {
        CustomAssertion::success(['ok' => true], 'is valid', 'domain check');
    }

    #[Test]
    public function mixedHistory(): void
    {
        Assert::same(1, 1);
        CustomAssertion::success('value', 'is custom');
        Assert::true(true);
    }

    #[Test]
    public function uncaughtFailure(): never
    {
        CustomAssertion::failure(new AssertionException('value', 'is valid', 'domain check', 'invalid', 'details'));
    }

    #[Test]
    public function caughtFailure(): void
    {
        $failure = new AssertionException('value', 'is valid', 'domain check', 'invalid', 'details');
        try {
            CustomAssertion::failure($failure);
        } catch (AssertionException $actual) {
            self::$caughtFailure = $actual;
            if ($actual !== $failure) {
                throw new \LogicException('Failure identity was not preserved');
            }
        }
    }

    #[Test]
    public function uncaughtDomainFailure(): never
    {
        CustomAssertion::failure(new DomainFailure(
            'value',
            'satisfies the domain rule',
            'domain check',
            'domain rule violated',
            'details',
        ));
    }

    #[Test]
    public function expectedDomainFailure(): never
    {
        Expect::exception(DomainFailure::class);
        CustomAssertion::failure(new DomainFailure(
            'value',
            'satisfies the domain rule',
            'domain check',
            'domain rule violated',
            'details',
        ));
    }

    #[Test]
    public function expectedComparisonFailure(): never
    {
        Expect::exception(AssertionException::class);
        CustomAssertion::failure(new ComparisonFailure(
            expected: 'expected',
            actual: 'actual',
            value: 'actual',
            assertion: 'equals expected',
            context: 'comparison',
            reason: 'different',
            details: 'diff',
        ));
    }

    #[Test]
    public function uncaughtFailFailure(): never
    {
        CustomAssertion::fail(['ok' => false], 'is valid', 'invalid', 'domain check', 'details');
    }

    #[Test]
    public function caughtFailFailure(): void
    {
        try {
            CustomAssertion::fail(['ok' => false], 'is valid', 'invalid', 'domain check', 'details');
        } catch (AssertionException $actual) {
            self::$caughtFailFailure = $actual;
        }
    }

    #[Test]
    public function expectedFailFailure(): never
    {
        Expect::exception(AssertionException::class);
        CustomAssertion::fail(['ok' => false], 'is valid', 'invalid', 'domain check', 'details');
    }

    #[Test]
    public function emptySuccessDescriptionIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class);
        CustomAssertion::success(1, '');
    }

    #[Test]
    public function emptyFailDescriptionIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class);
        CustomAssertion::fail(1, '', 'reason', 'context', 'details');
    }

    #[Test]
    public function emptyAssertionExceptionDescriptionIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class);
        new AssertionException('value', '', '', 'reason', '');
    }

    #[Test]
    public function unsupportedThrowableIsRejected(): never
    {
        /** @var mixed $failure */
        $failure = new \RuntimeException('unsupported');
        Expect::exception(\TypeError::class);
        CustomAssertion::failure($failure);
    }

    #[Test]
    public function emptyCustomAssertionDescriptionIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class);
        CustomAssertion::failure(new EmptyAssertionDescription('value', 'valid', '', 'reason', ''));
    }

    #[Test]
    public function validSuccessAfterValidation(): void
    {
        try {
            CustomAssertion::success(1, '');
        } catch (\InvalidArgumentException) {
            // Rejected input must not poison the active state for the next valid call.
        }

        CustomAssertion::success(1, 'after validation');
    }
}
