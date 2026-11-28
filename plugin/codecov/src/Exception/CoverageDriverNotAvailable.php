<?php

declare(strict_types=1);

namespace Testo\Codecov\Exception;

/**
 * Thrown when no supported coverage driver extension is available.
 *
 * @api
 */
final class CoverageDriverNotAvailable extends \RuntimeException
{
    /**
     * @param non-empty-string|null $reason Why a loaded extension cannot collect, replacing the default message.
     */
    public function __construct(?string $reason = null)
    {
        parent::__construct(
            $reason ?? 'No code coverage driver available. Install the turbocov, PCOV or XDebug extension.',
        );
    }
}
