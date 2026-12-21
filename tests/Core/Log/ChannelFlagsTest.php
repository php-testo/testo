<?php

declare(strict_types=1);

namespace Tests\Core\Log;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Core\Log\ChannelFlags;
use Testo\Core\Log\Separation;
use Testo\Data\DataSet;
use Testo\Test;

#[Test]
#[Covers(ChannelFlags::class)]
final class ChannelFlagsTest
{
    #[DataSet(['app.log', 'app.log', ''], 'no flags')]
    #[DataSet(['query.sql/c', 'query.sql', 'c'], 'one flag')]
    #[DataSet(['app.log/', 'app.log', ''], 'empty flag section')]
    #[DataSet(['app/n/c', 'app', 'n/c'], 'only the first slash separates')]
    #[DataSet(['/c', '/c', ''], 'nothing in front of the slash')]
    public function splitsTheNameFromTheFlags(string $channel, string $name, string $letters): void
    {
        [$actualName, $flags] = ChannelFlags::split($channel);

        Assert::same($actualName, $name);
        Assert::same((string) $flags, $letters);
    }

    #[DataSet(['', Separation::Line, false, false], 'none')]
    #[DataSet(['s', Separation::Stream, false, false], 'stream')]
    #[DataSet(['b', Separation::Block, false, false], 'block')]
    #[DataSet(['n', Separation::NewBlock, false, false], 'new block')]
    #[DataSet(['c', Separation::Line, true, false], 'card')]
    #[DataSet(['t', Separation::Line, false, true], 'test-only')]
    #[DataSet(['sn', Separation::NewBlock, false, false], 'last separation wins')]
    #[DataSet(['ns', Separation::Stream, false, false], 'last separation wins, reversed')]
    #[DataSet(['tcb', Separation::Block, true, true], 'combined')]
    #[DataSet(['xC/n', Separation::NewBlock, false, false], 'unknown letters are ignored')]
    public function readsLetters(string $letters, Separation $separation, bool $card, bool $testOnly): void
    {
        $flags = new ChannelFlags($letters);

        Assert::same($flags->separation, $separation);
        Assert::same($flags->card, $card);
        Assert::same($flags->testOnly, $testOnly);
        Assert::same((string) $flags, $letters);
    }
}
