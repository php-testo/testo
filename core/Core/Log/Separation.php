<?php

declare(strict_types=1);

namespace Testo\Core\Log;

/**
 * How a {@see Message} is separated from its neighbours of the same channel.
 *
 * @api
 */
enum Separation
{
    /**
     * Glued to the previous message as is.
     */
    case Stream;

    /**
     * Starts on a new line.
     */
    case Line;

    /**
     * At least one line break before and after.
     */
    case Block;

    /**
     * A blank line before and after.
     */
    case NewBlock;

    /**
     * Line breaks guaranteed in front of the message.
     *
     * @return int<0, 2>
     */
    public function breaksBefore(): int
    {
        return match ($this) {
            self::Stream => 0,
            self::Line, self::Block => 1,
            self::NewBlock => 2,
        };
    }

    /**
     * Line breaks guaranteed behind the message, once another one follows it.
     *
     * @return int<0, 2>
     */
    public function breaksAfter(): int
    {
        return match ($this) {
            self::Stream, self::Line => 0,
            self::Block => 1,
            self::NewBlock => 2,
        };
    }
}
