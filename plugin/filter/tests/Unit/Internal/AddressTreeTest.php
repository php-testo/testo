<?php

declare(strict_types=1);

namespace Tests\Filter\Unit\Internal;

use Internal\Path;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Core\Definition\CaseDefinitions;
use Testo\Expect;
use Testo\Filter\DataPointer;
use Testo\Filter\Internal\AddressTree;
use Testo\Test;
use Testo\Test\Internal\TestoAttributesLocatorInterceptor;
use Testo\Tokenizer\DefinitionLocator;
use Testo\Tokenizer\Reflection\FileDefinitions;
use Testo\Tokenizer\Reflection\TokenizedFile;
use Tests\Filter\Unit\Fixture\GroupedTestClass;
use Tests\Filter\Unit\Fixture\OtherGroupedTestClass;

/**
 * Fixture `GroupedTestClass.php` holds {@see GroupedTestClass} (dbTest, slowTest, plainTest,
 * multiTest) and {@see OtherGroupedTestClass} (apiTest, ungrouped); `functions.php` holds the free
 * functions firstFunctionTest and secondFunctionTest.
 */
#[Test]
#[Covers(AddressTree::class)]
final class AddressTreeTest
{
    private const CLASS_FQN = '\Tests\Filter\Unit\Fixture\GroupedTestClass';

    public function teamcityAddressSelectsOneMethodOfItsFile(): void
    {
        $tree = new AddressTree(['php_qn://' . self::classFile() . '::' . self::CLASS_FQN . '::dbTest']);

        Assert::same(self::select($tree, GroupedTestClass::class), ['dbTest' => null]);
        Assert::same(self::select($tree, OtherGroupedTestClass::class), []);
    }

    public function addressWithAnotherFileSelectsNothing(): void
    {
        $tree = new AddressTree([self::functionsFile() . '::' . self::CLASS_FQN . '::dbTest']);

        Assert::same(self::select($tree, GroupedTestClass::class), []);
        Assert::false($tree->matchesFile(self::definitions(self::classFile())->tokenizedFile));
    }

    public function addressWithoutFileMatchesInAnyFile(): void
    {
        $tree = new AddressTree([self::CLASS_FQN . '::slowTest', 'Tests\Filter\Unit\Fixture\OtherGroupedTestClass::apiTest']);

        Assert::same(self::select($tree, GroupedTestClass::class), ['slowTest' => null]);
        Assert::same(self::select($tree, OtherGroupedTestClass::class), ['apiTest' => null]);
        Assert::true($tree->matchesFile(self::definitions(self::classFile())->tokenizedFile));
        Assert::false($tree->matchesFile(self::definitions(self::functionsFile())->tokenizedFile));
    }

    public function namesCompareAsWholeFqns(): void
    {
        $tree = new AddressTree(['\Unit\Fixture\GroupedTestClass::dbTest', 'GroupedTestClass']);

        Assert::same(self::select($tree, GroupedTestClass::class), []);
        Assert::false($tree->matchesFile(self::definitions(self::classFile())->tokenizedFile));
    }

    public function caseAddressSelectsEveryTestOfTheCase(): void
    {
        $tree = new AddressTree([self::CLASS_FQN]);

        Assert::array(self::select($tree, GroupedTestClass::class))
            ->sameElementsAs([null, null, null, null])
            ->hasKeys('dbTest', 'slowTest', 'plainTest', 'multiTest');
        Assert::true($tree->matchesFile(self::definitions(self::classFile())->tokenizedFile));
    }

    public function fileUriSelectsEveryTestOfTheFile(): void
    {
        $tree = new AddressTree(['file://' . self::classFile()]);

        Assert::array(self::select($tree, GroupedTestClass::class))->hasCount(4);
        Assert::same(self::select($tree, OtherGroupedTestClass::class), ['apiTest' => null, 'ungrouped' => null]);
    }

    public function functionAddressSelectsTheFunction(): void
    {
        $tree = new AddressTree([self::functionsFile() . '::\Tests\Filter\Unit\Fixture\secondFunctionTest']);

        Assert::same(self::select($tree, null), ['secondFunctionTest' => null]);
    }

    public function functionAddressWithoutFileMatchesItsFile(): void
    {
        $tree = new AddressTree(['\Tests\Filter\Unit\Fixture\firstFunctionTest']);

        Assert::true($tree->matchesFile(self::definitions(self::functionsFile())->tokenizedFile));
        Assert::false($tree->matchesFile(self::definitions(self::classFile())->tokenizedFile));
    }

    public function dataSetsOfOneTestJoin(): void
    {
        $tree = new AddressTree([
            self::classFile() . '::' . self::CLASS_FQN . '::dbTest:0:1',
            self::CLASS_FQN . '::dbTest:0:3',
        ]);

        $pointer = self::select($tree, GroupedTestClass::class)['dbTest'];

        Assert::instanceOf($pointer, DataPointer::class);
        Assert::true($pointer->includes(0, 1));
        Assert::true($pointer->includes(0, 3));
        Assert::false($pointer->includes(0, 2));
    }

    public function wholeTestAbsorbsItsDataSets(): void
    {
        $tree = new AddressTree([self::CLASS_FQN . '::dbTest:0:1', self::CLASS_FQN . '::dbTest']);

        Assert::same(self::select($tree, GroupedTestClass::class), ['dbTest' => null]);
    }

    public function filesAreKnownOnlyWhenEveryAddressNamesOne(): void
    {
        $withFiles = new AddressTree([
            self::classFile() . '::' . self::CLASS_FQN,
            'file://' . self::functionsFile(),
        ]);
        $withoutFile = new AddressTree([self::classFile() . '::' . self::CLASS_FQN, self::CLASS_FQN]);

        Assert::same(
            \array_map('strval', $withFiles->files() ?? []),
            [self::normalize(self::classFile()), self::normalize(self::functionsFile())],
        );
        Assert::null($withoutFile->files());
        Assert::null((new AddressTree([]))->files());
    }

    public function rejectsAnAddressWithoutName(): never
    {
        Expect::exception(\InvalidArgumentException::class)->withMessageContaining('Foo::');

        new AddressTree(['Foo::']);
    }

    public function rejectsAnEmptyFilePart(): never
    {
        Expect::exception(\InvalidArgumentException::class);

        new AddressTree(['::\Foo']);
    }

    public function rejectsAnEmptyFileUri(): never
    {
        Expect::exception(\InvalidArgumentException::class);

        new AddressTree(['file://']);
    }

    /**
     * @param class-string|null $class Case to select from; null for the case of free functions.
     * @return array<array-key, DataPointer|null>
     */
    private static function select(AddressTree $tree, ?string $class): array
    {
        $file = $class === null ? self::functionsFile() : self::classFile();
        foreach (self::definitions($file)->cases->getCases() as $case) {
            if ($case->reflection?->getName() === $class) {
                return $tree->select($case);
            }
        }

        Assert::fail("No case `{$class}` in the fixture.");
    }

    private static function definitions(string $path): FileDefinitions
    {
        $file = new TokenizedFile(file: new \SplFileInfo($path), path: $path);
        $definitions = new FileDefinitions(
            $file,
            classes: DefinitionLocator::getClasses($file),
            functions: DefinitionLocator::getFunctions($file),
        );

        (new TestoAttributesLocatorInterceptor())
            ->locateTestCases($definitions, static fn(FileDefinitions $f): CaseDefinitions => $f->cases);

        return $definitions;
    }

    private static function classFile(): string
    {
        return (string) (new \ReflectionClass(GroupedTestClass::class))->getFileName();
    }

    private static function functionsFile(): string
    {
        return \dirname(__DIR__) . '/Fixture/functions.php';
    }

    private static function normalize(string $path): string
    {
        return (string) Path::create($path)->absolute();
    }
}
