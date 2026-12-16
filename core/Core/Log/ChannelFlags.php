<?php

declare(strict_types=1);

namespace Testo\Core\Log;

/**
 * Rendering flags of a single {@see Message}, written after the channel name: `query.sql/c`.
 *
 * The letters are listed in {@see \Testo\Common\Messenger}.
 *
 * @psalm-immutable
 * @api
 */
final readonly class ChannelFlags implements \Stringable
{
    /**
     * How the message is separated from its neighbours.
     */
    public Separation $separation;

    /**
     * The message is rendered on its own, never merged with its neighbours. Supersedes {@see $separation}.
     */
    public bool $card;

    /**
     * The message is hidden in views that aggregate several tests.
     */
    public bool $testOnly;

    /**
     * @param string $letters Flag letters as written. Unknown ones have no effect here but are kept, so a
     *        consumer that knows more flags than this version still receives them.
     */
    public function __construct(
        private string $letters = '',
    ) {
        $separation = Separation::Line;
        $card = false;
        $testOnly = false;
        foreach (\str_split($letters) as $letter) {
            match ($letter) {
                's' => $separation = Separation::Stream,
                'b' => $separation = Separation::Block,
                'n' => $separation = Separation::NewBlock,
                'c' => $card = true,
                't' => $testOnly = true,
                default => null,
            };
        }

        $this->separation = $separation;
        $this->card = $card;
        $this->testOnly = $testOnly;
    }

    /**
     * Splits a channel as a producer writes it into the bare channel name and the flags.
     *
     * A string that starts with `/` has no name to strip the flags from and is taken as a name whole.
     *
     * @param non-empty-string $channel
     * @return array{non-empty-string, self}
     *
     * @psalm-pure
     */
    public static function split(string $channel): array
    {
        $parts = \explode('/', $channel, 2);

        return $parts[0] === ''
            ? [$channel, new self()]
            : [$parts[0], new self($parts[1] ?? '')];
    }

    /**
     * The flag letters as written, without the leading `/`.
     */
    #[\Override]
    public function __toString(): string
    {
        return $this->letters;
    }
}
