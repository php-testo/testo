<?php

declare(strict_types=1);

namespace Testo\Codecov\Result;

/**
 * A single branch within a function's control flow graph.
 *
 * A driver that tracks blocks rather than edges (turbocov) leaves {@see $out} and {@see $outHit} null:
 * such a branch counts as one unit, covered when {@see $hit}. An empty list means a block without
 * outgoing edges, such as one ending in `return`.
 *
 * @api
 */
final readonly class BranchCoverage
{
    public function __construct(
        /** @var int<0, max> Opcode index where this branch starts, or the block number when edges are unknown. */
        public int $opStart,

        /** @var int<0, max> Opcode index where this branch ends, or the block number when edges are unknown. */
        public int $opEnd,

        /** @var int<1, max> Source line where this branch starts. */
        public int $lineStart,

        /** @var int<1, max> Source line where this branch ends. */
        public int $lineEnd,

        /** Whether this branch was executed. */
        public bool $hit,

        /** @var list<int<0, max>>|null Outgoing branch opcode indices; null when edges are unknown. */
        public ?array $out,

        /** @var list<bool>|null Whether each outgoing branch was taken; null when edges are unknown. */
        public ?array $outHit,
    ) {}

    public function merge(self $other): self
    {
        return new self(
            $this->opStart,
            $this->opEnd,
            $this->lineStart,
            $this->lineEnd,
            $this->hit || $other->hit,
            $this->out,
            $this->outHit === null || $other->outHit === null
                ? $this->outHit
                : \array_map(
                    static fn(bool $a, bool $b): bool => $a || $b,
                    $this->outHit,
                    $other->outHit,
                ),
        );
    }
}
