---
name: testo-coverage
description: 'Configure code coverage in Testo via CodecovPlugin, choose coverage level (Line/Branch/Path), wire up reports (Clover/Cobertura/PHPUnit XML), use #[Covers] / #[CoversNothing] on tests, and leave code out with @codeCoverageIgnore. Use when the user asks about "code coverage", "clover", "cobertura", "infection coverage XML", `#[Covers]`, or `@codeCoverageIgnore`.'
---

# Code coverage with Testo

Coverage is opt-in via the **`CodecovPlugin`** in `testo.php`. The plugin needs:

1. A coverage **level** — `Line`, `Branch`, or `Path` (each adds cost and information).
2. One or more **report writers** — Clover, Cobertura, PHPUnit XML.
3. A coverage driver on the runner: turbocov, PCOV, or Xdebug ≥ 3.1 in coverage mode (checked in that order). Without one of them, the plugin will skip. The coverage mode can be set via `xdebug.mode=coverage`, the `-d xdebug.mode=coverage` CLI flag, **or** the `XDEBUG_MODE=coverage` env var — Testo resolves the active mode with `xdebug_info('mode')`, so the env override (used by `composer infect` and IDE coverage runners) counts.

Exact class names and constructor parameters are authoritative in the installed `vendor/testo/codecov` —
verify against it before editing.

## Canonical wiring in `testo.php`

```php
use Testo\Application\Config\ApplicationConfig;
use Testo\Codecov\CodecovPlugin;
use Testo\Codecov\Config\CoverageLevel;
use Testo\Codecov\Report\CloverReport;
use Testo\Codecov\Report\CoberturaReport;
use Testo\Codecov\Report\PhpUnitXmlReport;

return new ApplicationConfig(
    src: ['src'],
    suites: [/* ... */],
    plugins: [
        new CodecovPlugin(
            level: CoverageLevel::Line,
            reports: [
                new CloverReport(__DIR__ . '/runtime/clover.xml', 'MyProject'),
                new CoberturaReport(__DIR__ . '/runtime/cobertura.xml'),
                new PhpUnitXmlReport(outputDir: __DIR__ . '/runtime/coverage-xml'),
            ],
        ),
    ],
);
```

`src` is the coverage scope: every `.php` file under it that holds code appears in the reports. A file no test loaded is listed with its executable lines uncovered, estimated from its tokens without loading it, so an untested class lowers the total instead of being left out. The estimate counts only lines every coverage driver reports, so a file's line count can grow once a test loads it, and reports of several suites merged line by line never keep a line uncovered that the suite loading the file does not report.

Then enable on the CLI:

```
vendor/bin/testo --coverage
vendor/bin/testo --no-coverage   # explicit off, overrides config
```

`--coverage` makes coverage **mandatory** (`CoverageMode::Always`): the run aborts with
`CoverageDriverNotAvailable` (non-zero exit) when no turbocov/PCOV/Xdebug driver is present — even with no
report flags. That makes a bare `vendor/bin/testo --coverage` a handy CI gate to assert the driver
is actually available. `--no-coverage` always wins over everything.

## CLI report flags (no `testo.php` needed)

A `CodecovPlugin` ships in the application defaults in **shadow** (inert) mode, so three flags let
external tools (the IDE plugin, Infection) pin report destinations **without any `testo.php` change**:

```
vendor/bin/testo --coverage-clover=build/clover.xml
vendor/bin/testo --coverage-cobertura=build/cobertura.xml
vendor/bin/testo --coverage-xml=build/coverage-xml      # directory, for Infection
```

- **Soft activation.** Passing any of these implies coverage collection *if a driver is available*;
  with no driver the run skips silently (no file). `--no-coverage` still wins and disables it.
- **Parallel with your config.** If `testo.php` already declares a `CodecovPlugin`, the flag-driven
  reports run **alongside** your configured ones — both sets of files are written. The two are
  **merged** into a single coverage collection (no double overhead): the deepest requested level
  wins, test-type filters are unioned, and every report (yours + the CLI ones) is emitted.
- The shadow stays fully inert when no report flag is present, so default behavior is unchanged.

## Choosing the level on the CLI

```
vendor/bin/testo --coverage-level=branch --coverage-clover=build/clover.xml
```

`--coverage-level` takes `line`, `branch` or `path` (case-insensitive) and **pins** the depth for the
whole run — it wins over every `CodecovPlugin(level: …)`, including when it asks for less. An unknown
value aborts the run rather than falling back.

Without the flag the configured levels are merged and the deepest wins, so a
`new CodecovPlugin(level: CoverageLevel::Branch)` in `testo.php` still applies to a run that only the
CLI report flags activated.

## Picking the coverage level

| Level | Cost | When |
|---|---|---|
| `Line` | Low | Default for CI gates. |
| `Branch` | Medium | When you need to be sure `if`/`match`/`?:` branches are exercised. |
| `Path` | High | Mutation testing setup, exhaustive analysis. Usually local-only. |

Don't ship `Path` on every CI run — it's the slowest. Reserve it for mutation testing or scheduled jobs.

**With fibers (`#[RunInFiber]`), use `Line` only.** `Branch` and `Path` enable Xdebug's branch
analysis, which corrupts memory and crashes the process when it runs inside a fiber — no PHP error, no
report. The bug persists in current Xdebug builds (reproduced on 3.5.3). Testo tries to stop such a
test with `BranchCoverageUnsafeInFiber`, but the guard is tied to the Xdebug version and doesn't fire
on every build — don't rely on it. PCOV is unaffected (it only does `Line` anyway).

## turbocov

[turbocov](https://github.com/shipmonk-rnd/turbocov) records a line only the first time it runs in a
test, so it adds a fraction of PCOV's overhead. It needs PHP 8.2 or newer on Linux or macOS, and cannot
be loaded next to Xdebug or PCOV.

turbocov collects `Branch` only when PHP starts with `turbocov.branches=1` (`php.ini` or `-d`, never
`ini_set()`); without it every level falls back to `Line`. It has no `Path`, which falls back to `Branch`.
A turbocov branch is a block of code, counted once and covered when it ran, while Xdebug counts each way
out of a decision. Blocks are the softer measure: an `if` without `else` whose condition was never false
looks fully covered. Clover counts the blocks in the `conditionals` metrics and Cobertura in
`branch-rate`, but neither marks a line as a condition for them.

It instruments only the files under `turbocov.collect_paths`, which it reads when PHP compiles a file:
set it in `php.ini` or with `-d`, never with `ini_set()`. Point it at a root that contains the
configured `src` (`php -d turbocov.collect_paths=/app/src vendor/bin/testo --coverage`); the `src`
filter of `testo.php` narrows the report further, and files outside `collect_paths` never appear in it.

A narrower `collect_paths` is fine, such as a list of changed files for PR-only coverage
(`-d turbocov.collect_paths=@changed.txt`). One that shares no path with `src` would report nothing,
so Testo treats it like a turbocov that cannot collect.

A turbocov that is loaded but cannot collect (no `collect_paths`, one outside `src`, a conflicting
extension) yields to PCOV or Xdebug when one is present. Under `--coverage` with no other driver,
`CoverageDriverNotAvailable` carries the reason, such as `turbocov.collect_paths is not set`.

## `#[Covers]` and `#[CoversNothing]`

Declare which production classes a test exercises. The test is credited only with lines inside its targets; anything else it ran stays in the report as uncovered unless another test covers it, so a narrow `#[Covers]` never hides code from the total.

```php
use Testo\Codecov\Covers;
use Testo\Codecov\CoversNothing;

#[Test]
#[Covers(UserService::class)]              // class-level — applies to every test in the class
final class UserServiceTest { /* ... */ }

#[Test]
#[Covers(OrderTotal::class)]
#[Covers(TaxCalculator::class)]            // repeatable: multiple covered targets
final class CheckoutTest { /* ... */ }

#[Test]
#[CoversNothing]                            // explicitly exclude from coverage attribution
final class SmokeTest { /* ... */ }
```

Rules (this is project policy in many Testo codebases — confirm before changing):

- **Class-level `#[Covers]`** when every test in the class covers the same production class. This is the default.
- **Method-level `#[Covers]`** when tests in the same class cover different classes.
- Free functions: pass the FQN as a string — `#[Covers('App\\helpers\\format_money')]`.

### Leaving code out: `@codeCoverageIgnore`

Code no test can reach on purpose (a defensive guard, a platform branch) is left out of the reports with the PHPUnit annotations, read the same way:

```php
if ($handle === false) {
    exit(1); // @codeCoverageIgnore
}

// @codeCoverageIgnoreStart
if (\PHP_OS_FAMILY === 'Windows') {
    $path = \strtolower($path);
}
// @codeCoverageIgnoreEnd

/**
 * @codeCoverageIgnore
 */
public function debugDump(): void { /* ... */ }
```

- `// @codeCoverageIgnore` leaves out the line it sits on. The comment must hold nothing else: `// @codeCoverageIgnore because…` ignores nothing.
- `// @codeCoverageIgnoreStart` … `// @codeCoverageIgnoreEnd` leaves out every line between them, inclusive. A `Start` without an `End` ignores nothing.
- `@codeCoverageIgnore` anywhere in the docblock of a class, trait, enum, function or method leaves out the whole declaration.

Ignored lines vanish from the report instead of counting as uncovered, in files no test loaded too. A branch lying wholly on ignored lines goes with them, along with the paths and exits into it, so an ignored guard no longer leaves its `if` partly covered. There is no switch to turn the annotations off.

### Tests a plugin runs: `CoverageScope`

A plugin whose tests have no method of their own to carry `#[Covers]` (a harness running fixtures through one shared probe) attaches a `Testo\Codecov\CoverageScope` to the `TestInfo` from an interceptor outer to coverage (`order` below `InterceptorOptions::ORDER_COVERAGE`):

```php
return $next($info->withAttribute(CoverageScope::class, new CoverageScope(new Covers(Rule::class))));
```

The scope is a default — `#[Covers]` / `#[CoversNothing]` on the test method or its class still win — and it opts the test into collection whatever its type, so it needs no `testTypes` entry in `CodecovPlugin`. `testo/bridge-rector`'s harness scopes each rule's fixtures to the rule this way.

## Reports cheat-sheet

| Report | Format id | Typical consumer |
|---|---|---|
| `CloverReport` | `clover` | Codecov, Coveralls, GitHub coverage diffs. |
| `CoberturaReport` | `cobertura` | GitLab/Jenkins coverage UI. |
| `PhpUnitXmlReport` | `coverage-xml` | **Infection** (mutation testing). |

For Infection, point `infection.json`'s `coverage.path` at the directory you gave to `PhpUnitXmlReport`.

Every written report is announced, not printed: the run dispatches
`Testo\Event\Report\ReportFileGenerating` once it knows coverage will be collected and
`ReportFileGenerated` after the file is written, and whichever renderer owns stdout states it — a plain
line in a terminal, a `##teamcity[testoReport …]` service message under `--teamcity`. The format id in
the table is what a consumer switches on.

`CoverageReport` therefore has two methods: `generate()` and `info(): ReportInfo`
(`Testo\Core\Report\ReportInfo` — format, label, and a `Stringable` location). The location is what a
consumer opens: for a report that fills a directory, the index inside it rather than the directory; for
one that uploads its data, whatever URL it lands on.

A report that cannot write its target throws `Testo\Codecov\Exception\CoverageReportNotWritten`, naming
the path and the filesystem's reason. The remaining reports are still written, then the run exits
non-zero. A custom report should throw the same exception on a failed write.

```php
final readonly class MyReport implements CoverageReport
{
    public function __construct(private string $path) {}

    public function generate(CoverageResult $result): void { /* write $this->path */ }

    public function info(): ReportInfo
    {
        return new ReportInfo('my-format', 'My coverage', Path::create($this->path));
    }
}
```

## Pitfalls

- No coverage written? Check the active Xdebug mode includes `coverage` — set it via `xdebug.mode`, `-d xdebug.mode=coverage`, or `XDEBUG_MODE=coverage` (or load PCOV or turbocov). Testo skips the driver if none is available.
- A report landed in the project root under a name like `C:\Users\...`? A Windows path reached a Linux PHP (WSL, Docker): it has no `/`, so it reads as a relative file name. Pass the path as the interpreter sees it (`/mnt/c/...`).
- `clover.xml` empty? Suite-level finder probably excludes the `src` directory you expected — verify the `FinderConfig` covers it.
- Don't enable coverage in benchmark suites — it falsifies timings.
- Coverage under `#[RunInFiber]` costs an extra driver stop/start per suspension (the window is closed
  around every fiber switch so each test keeps its own lines). Suspension-heavy tests pay for it — a
  reason to keep coverage runs on `Line` and off the interleaving-heavy suites.
- Don't write `#[Covers(SomeInterface::class)]` — point at concrete classes that own the executable code.
- Don't combine `#[Covers]` and `#[CoversNothing]` on the same class/method — pick one.
