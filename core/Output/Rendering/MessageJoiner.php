<?php

declare(strict_types=1);

namespace Testo\Output\Rendering;

use Testo\Core\Log\Message;
use Testo\Core\Log\Separation;

/**
 * Merges a sequence of channel {@see Message}s into groups by their flags.
 *
 * A group is a run of messages of one channel; a card is a group of its own. Within a group, line
 * breaks are added where the messages' {@see Separation} misses them, and never removed.
 *
 * @internal
 */
final class MessageJoiner
{
    /**
     * Channel of the open group; `null` before the first message, after a card and after a reset.
     *
     * @var non-empty-string|null
     */
    private ?string $channel = null;

    /**
     * Separation of the last message, `null` while no group is open: what it guarantees behind itself
     * is only added once another message follows.
     */
    private ?Separation $separation = null;

    /**
     * Line breaks the output ends on. A group opens at the start of a line, which counts as one.
     *
     * Only tracks the messages. Callers write other things to the same sink — a test's result line, a
     * batch header — which is why {@see reset()} restores the assumption: it is called at a boundary the
     * caller has just terminated with a newline of its own.
     *
     * @var int<0, max>
     */
    private int $trailingBreaks = 1;

    public function reset(): void
    {
        $this->channel = null;
        $this->separation = null;
        $this->trailingBreaks = 1;
    }

    /**
     * Whether the last message ended its line.
     */
    public function atLineStart(): bool
    {
        return $this->trailingBreaks > 0;
    }

    /**
     * Takes the next message.
     *
     * @return string|null Line breaks to put between the open group and the message, or `null` when the
     *         message opens a new group.
     */
    public function join(Message $message): ?string
    {
        $content = $message->content;
        $separation = $message->flags->separation;

        if ($message->channel === $this->channel && !$message->flags->card) {
            $required = \max($this->separation?->breaksAfter() ?? 0, $separation->breaksBefore());
            $leading = \substr_count($content, "\n", 0, \strspn($content, "\r\n"));
            $missing = \max(0, $required - $this->trailingBreaks - $leading);
            $padding = \str_repeat("\n", $missing);
            $this->trailingBreaks += $missing;
        } else {
            $padding = null;
            $this->trailingBreaks = 1;
        }

        // A card closes its group, so whatever follows opens another.
        $this->channel = $message->flags->card ? null : $message->channel;
        $this->separation = $separation;

        $text = \rtrim($content, "\r\n");
        /** @var int<0, max> $breaks */
        $breaks = \substr_count($content, "\n", \strlen($text));
        $this->trailingBreaks = $text === ''
            ? $this->trailingBreaks + $breaks
            : $breaks;

        return $padding;
    }
}
