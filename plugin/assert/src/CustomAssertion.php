<?php

declare(strict_types=1);

namespace Testo\Assert;

use Testo\Assert\Internal\StaticState;
use Testo\Assert\Internal\Support;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Common\Attribute\AssertMethod;

/**
 * Public entry point for custom assertion helpers.
 *
 * Custom assertions report success and failures through these static methods so that
 * results are recorded as part of the current test.
 *
 * @api
 */
final class CustomAssertion
{
    /**
     * Records a successful custom assertion.
     *
     * @param mixed $actual The actual value that was asserted.
     * @param non-empty-string $assertion The assertion result description, e.g. "is greater than zero".
     * @param string $context Optional user-provided context describing what is being asserted.
     *
     * @throws \InvalidArgumentException when the assertion description is empty.
     */
    public static function success(mixed $actual, string $assertion, string $context = ''): void
    {
        $assertion === '' and throw new \InvalidArgumentException('Assertion description must not be empty.');
        StaticState::success($actual, $assertion, $context);
    }

    /**
     * Records a failed custom assertion with a generated reason and optional details.
     *
     * @param mixed $actual The actual value that was asserted.
     * @param non-empty-string $assertion The assertion result description, e.g. "is greater than zero".
     * @param string $reason The reason for the assertion failure.
     * @param string $context Optional user-provided context describing what is being asserted.
     * @param string $details The detailed assertion failure information (diff).
     *
     * @throws AssertionException always, describing the failed assertion.
     * @throws \InvalidArgumentException when the assertion description is empty.
     */
    #[AssertMethod]
    public static function fail(
        mixed $actual,
        string $assertion,
        string $reason,
        string $context = '',
        string $details = '',
    ): never {
        StaticState::fail(new AssertionException(
            value: Support::stringify($actual),
            assertion: $assertion,
            context: $context,
            reason: $reason,
            details: $details,
        ));
    }

    /**
     * Records a failed custom assertion from an existing assertion failure record.
     *
     * @param AssertionException $failure The assertion failure record to report.
     *
     * @throws AssertionException always, re-reporting the given failure.
     * @throws \InvalidArgumentException when the failure record has an empty assertion description.
     */
    #[AssertMethod]
    public static function failure(AssertionException $failure): never
    {
        $failure->getAssertion() === '' and throw new \InvalidArgumentException('Assertion description must not be empty.');
        StaticState::fail($failure);
    }
}
