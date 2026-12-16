<?php

declare(strict_types=1);

namespace Testo\Output\Rendering;

use Testo\Core\Log\Message;
use Testo\Core\Log\Separation;
use Testo\Output\Terminal\Renderer\Style;

/**
 * Renders a stream of channel {@see Message}s for human-facing output (terminal, TeamCity, ...).
 *
 * Keeps track of the active channel and prints a colored channel header — the channel name in a
 * stable, name-derived color, followed by the (dimmed) time of the channel's first message — only
 * when the channel changes or a message is a card. Consecutive messages of the same channel share the
 * header and are joined by their {@see Separation}: line breaks are added where missing, never removed.
 *
 * Stateful, and scoped to one block of output rather than to the stream: interleaved tests each get
 * their own instance, so a block always opens with a fresh header and never inherits another test's
 * channel. Call {@see reset()} at a boundary inside a block — data sets share their batch's — so the
 * next message opens a header of its own. Callers must skip empty content (the returned string is
 * only guaranteed non-empty when the given content is).
 *
 * @internal
 */
final class ChannelRenderer
{
    /**
     * Channel whose header is currently open; `null` before the first message, after a card and after
     * a reset.
     *
     * @var non-empty-string|null
     */
    private ?string $lastChannel = null;

    /**
     * Separation of the last rendered message, `null` while no header is open: what it guarantees
     * behind itself is only written once another message follows.
     */
    private ?Separation $lastSeparation = null;

    /**
     * Line breaks the rendered output ends on, so a header or a separated message adds only the
     * missing ones.
     *
     * Only tracks content this renderer produced. Callers write other things to the same sink — a
     * test's result line, a batch header — which is why {@see reset()} restores the assumption: it is
     * called at a boundary the caller has just terminated with a newline of its own.
     *
     * @var int<0, max>
     */
    private int $trailingBreaks = 1;

    public function reset(): void
    {
        $this->lastChannel = null;
        $this->lastSeparation = null;
        $this->trailingBreaks = 1;
    }

    /**
     * @return non-empty-string
     */
    public function render(Message $message): string
    {
        $content = $message->content;
        $separation = $message->flags->separation;

        if ($message->channel === $this->lastChannel && !$message->flags->card) {
            $required = \max($this->lastSeparation?->breaksAfter() ?? 0, $separation->breaksBefore());
            $leading = \substr_count($content, "\n", 0, \strspn($content, "\r\n"));
            $missing = \max(0, $required - $this->trailingBreaks - $leading);
            $prefix = \str_repeat("\n", $missing);
            $this->trailingBreaks += $missing;
        } else {
            // Keep the header on its own line: break only if the previous content didn't already.
            $prefix = ($this->trailingBreaks > 0 ? '' : "\n") . self::header($message->channel, $message->time) . "\n";
            $this->trailingBreaks = 1;
        }

        // A card closes its group, so whatever follows opens a header of its own.
        $this->lastChannel = $message->flags->card ? null : $message->channel;
        $this->lastSeparation = $separation;

        $text = \rtrim($content, "\r\n");
        /** @var int<0, max> $breaks */
        $breaks = \substr_count($content, "\n", \strlen($text));
        $this->trailingBreaks = $text === ''
            ? $this->trailingBreaks + $breaks
            : $breaks;

        return $prefix . $content;
    }

    /**
     * A channel header: the channel name highlighted in a stable, name-derived color, followed by
     * the (dimmed) wall-clock time of the channel's first message. {@see Style} strips the ANSI when
     * colors are disabled, leaving a plain `[channel] HH:MM:SS.mmm` header.
     *
     * @param non-empty-string $channel
     * @return non-empty-string
     */
    private static function header(string $channel, float $time): string
    {
        // Black is omitted on purpose — it is invisible on a dark terminal.
        $palette = [
            Color::Cyan,
            Color::Magenta,
            Color::Yellow,
            Color::Green,
            Color::Blue,
            Color::Red,
            Color::White,
            Color::Gray,
        ];
        $color = $palette[\abs(\crc32($channel)) % \count($palette)];

        return Style::colorize("[{$channel}]", $color) . ' ' . Style::dim(self::formatTime($time));
    }

    /**
     * Formats a {@see \microtime()} timestamp as `HH:MM:SS.mmm` wall-clock time.
     *
     * @return non-empty-string
     */
    private static function formatTime(float $time): string
    {
        $seconds = (int) $time;
        $millis = \min(999, (int) \round(($time - (float) $seconds) * 1000.0));

        /** @var non-empty-string */
        return \date('H:i:s', $seconds) . \sprintf('.%03d', $millis);
    }
}
