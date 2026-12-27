<?php

declare(strict_types=1);

namespace Testo\Filter\Internal;

use Internal\Path;
use Testo\Core\Definition\CaseDefinition;
use Testo\Filter\DataPointer;
use Testo\Tokenizer\Reflection\TokenizedFile;

/**
 * Test addresses of {@see \Testo\Filter::$addresses}, grouped by file and then by code name, so each
 * filtering stage looks up its own level by key.
 *
 * A null pointer selects every data set of what it is attached to.
 *
 * @internal
 * @psalm-internal Testo\Filter
 */
final class AddressTree
{
    /** Key of the addresses given without a file: they match in any file. */
    private const ANY_FILE = '';

    /**
     * Addresses per absolute file path. `units` are class and function FQNs, `methods` are method
     * names per class FQN, both without the leading `\`.
     *
     * @var array<string, array{
     *     whole: bool,
     *     units: array<non-empty-string, DataPointer|null>,
     *     methods: array<non-empty-string, array<non-empty-string, DataPointer|null>>,
     * }>
     */
    private array $files = [];

    /**
     * @param list<non-empty-string> $addresses
     *
     * @throws \InvalidArgumentException When an address cannot be parsed.
     */
    public function __construct(array $addresses)
    {
        foreach ($addresses as $address) {
            $this->add($address);
        }
    }

    /**
     * Pointer selecting what either of the two selects.
     */
    public static function merge(?DataPointer $a, ?DataPointer $b): ?DataPointer
    {
        return $a === null || $b === null ? null : $a->union($b);
    }

    public function isEmpty(): bool
    {
        return $this->files === [];
    }

    /**
     * Files the addresses name, or null when an address names none and so may match in any file.
     *
     * @return list<Path>|null
     */
    public function files(): ?array
    {
        if ($this->files === [] || isset($this->files[self::ANY_FILE])) {
            return null;
        }

        return \array_map(Path::create(...), \array_keys($this->files));
    }

    /**
     * Whether the file may hold an addressed test. A method address is anchored on its class, which
     * is declared in the case file even when the method is inherited from another one.
     */
    public function matchesFile(TokenizedFile $file): bool
    {
        if (isset($this->files[self::key($file->path)])) {
            return true;
        }

        $any = $this->files[self::ANY_FILE] ?? null;
        if ($any === null) {
            return false;
        }

        foreach ($file->getClasses() as $class) {
            if (\array_key_exists($class, $any['units']) || isset($any['methods'][$class])) {
                return true;
            }
        }

        foreach ($file->getFunctions() as $function) {
            if (\array_key_exists($function, $any['units'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tests of the case the addresses select, keyed as in the case's test list, each with the data
     * sets selected of it.
     *
     * @return array<array-key, DataPointer|null>
     */
    public function select(CaseDefinition $case): array
    {
        $class = $case->reflection?->getName();
        $selected = [];

        foreach ([self::key($case->file), self::ANY_FILE] as $key) {
            $node = $this->files[$key] ?? null;
            if ($node === null) {
                continue;
            }

            foreach ($case->tests->getTests() as $name => $test) {
                $test = $test->reflection->getName();
                $pointers = $node['whole'] ? [null] : [];

                if ($class === null) {
                    \array_key_exists($test, $node['units']) and $pointers[] = $node['units'][$test];
                } else {
                    \array_key_exists($class, $node['units']) and $pointers[] = $node['units'][$class];
                    $methods = $node['methods'][$class] ?? [];
                    \array_key_exists($test, $methods) and $pointers[] = $methods[$test];
                }

                foreach ($pointers as $pointer) {
                    self::put($selected, $name, $pointer);
                }
            }
        }

        return $selected;
    }

    /**
     * @param array<array-key, DataPointer|null>|null $selection
     */
    private static function put(?array &$selection, string|int $key, ?DataPointer $pointer): void
    {
        $selection ??= [];
        $selection[$key] = \array_key_exists($key, $selection)
            ? self::merge($selection[$key], $pointer)
            : $pointer;
    }

    private static function key(Path $path): string
    {
        return (string) $path->absolute();
    }

    private static function invalid(string $address): \InvalidArgumentException
    {
        return new \InvalidArgumentException("Invalid test address `{$address}`.");
    }

    /**
     * @param non-empty-string $address
     */
    private function add(string $address): void
    {
        $line = \trim($address);
        \str_starts_with($line, 'php_qn://') and $line = \substr($line, 9);

        if (\str_starts_with($line, 'file://')) {
            $file = \substr($line, 7);
            $file === '' and throw self::invalid($address);
            $this->node($file)['whole'] = true;
            return;
        }

        # The file ends where the FQN begins: at `::\`, the form TeamCity writes. A Windows drive
        # colon or a bare `Class::method` never makes that sequence.
        $separator = \strpos($line, '::\\');
        [$file, $fqn] = $separator === false
            ? [null, $line]
            : [\substr($line, 0, $separator), \substr($line, $separator + 2)];
        $file === '' and throw self::invalid($address);

        \preg_match('/^\\\\?([^:]+)(?:::([^:]+))?(?::(\\d+)(?::(\\d+))?)?$/', $fqn, $match) === 1
            or throw self::invalid($address);

        /** @var non-empty-string $name */
        $name = $match[1];
        $method = $match[2] ?? '';
        $pointer = ($match[3] ?? '') === ''
            ? null
            : new DataPointer((int) $match[3], ($match[4] ?? '') === '' ? null : (int) $match[4]);

        $node = &$this->node($file);
        if ($method === '') {
            self::put($node['units'], $name, $pointer);
        } else {
            self::put($node['methods'][$name], $method, $pointer);
        }
    }

    /**
     * @return array{
     *     whole: bool,
     *     units: array<non-empty-string, DataPointer|null>,
     *     methods: array<non-empty-string, array<non-empty-string, DataPointer|null>>,
     * }
     */
    private function &node(?string $file): array
    {
        $key = $file === null ? self::ANY_FILE : self::key(Path::create($file));
        $this->files[$key] ??= ['whole' => false, 'units' => [], 'methods' => []];

        return $this->files[$key];
    }
}
