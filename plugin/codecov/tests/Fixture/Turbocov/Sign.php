<?php

declare(strict_types=1);

namespace Tests\Codecov\Fixture\Turbocov;

final class Sign
{
    public static function of(int $value): string
    {
        if ($value < 0) {
            return 'negative';
        }

        return 'positive';
    }
}
