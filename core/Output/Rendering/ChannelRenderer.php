<?php

declare(strict_types=1);

namespace Testo\Output\Rendering;

use Testo\Core\Log\Message;
use Testo\Output\Terminal\Renderer\Style;

/**
 * Renders a stream of channel {@see Message}s for human-facing output (terminal, TeamCity, ...).
 *
 * Keeps track of the active channel and prints a colored channel header — the channel name in a
 * stable, name-derived color, followed by the (dimmed) time of the channel's first message — only
 * when the channel changes or a message is a card. Consecutive messages of the same channel share the
 * header and are joined by {@see MessageJoiner}.
 *
 * Stateful, and scoped to one block of output rather than to the stream: interleaved tests each get
 * their own instance, so a block always opens with a fresh header and never inherits another test's
 * channel. Call {@see reset()} at a boundary inside a block — data sets share their batch's — so the
 * next message opens a header of its own. Callers must skip empty content (the returned string is
 * only guaranteed non-empty when the given content is).
 *
 * @internal
 */
final readonly class ChannelRenderer
{
    private MessageJoiner $joiner;

    public function __construct()
    {
        $this->joiner = new MessageJoiner();
    }

    public function reset(): void
    {
        $this->joiner->reset();
    }

    /**
     * @return non-empty-string
     */
    public function render(Message $message): string
    {
        // Read before joining, which moves the joiner past the message.
        $atLineStart = $this->joiner->atLineStart();
        $prefix = $this->joiner->join($message)
            ?? ($atLineStart ? '' : "\n") . self::header($message->channel, $message->time) . "\n";

        return $prefix . $message->content;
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
     */
    private static function formatTime(float $time): string
    {
        $totalSeconds = (int) $time;
        $millis = \min(999, (int) \round(($time - (float) $totalSeconds) * 1000.0));
        $s = $totalSeconds % 60;
        $m = (int) ($totalSeconds / 60) % 60;
        $h = (int) ($totalSeconds / 3600) % 24;

        return \sprintf('%02d:%02d:%02d.%03d', $h, $m, $s, $millis);
    }
}
