---
name: testo-run-tests
description: Use only when you are about to run or rerun tests with Testo. Covers test selection, CLI options, and interpreting the result.
---

# Running Testo tests

Always run through the Testo CLI, and always with `--json`:

```
vendor/bin/testo --json
```

`--json` replaces the human progress stream with one compact JSON object on stdout: a run
summary plus the failed tests only. Passing, skipped, and risky tests collapse into counts, so
even a large suite costs almost no context. The human-readable terminal output is not a stable
interface — parse the JSON. When a human also needs terminal output (CI logs), use
`--log-json=build/report.json` instead: same JSON to a file, terminal output kept.

## Reading the report

```json
{
    "status": "failed",
    "duration": 1.42,
    "totals": {"total": 120, "assertions": 342, "passed": 118, "failed": 1, "error": 1},
    "failures": [
        {
            "test": "App\\Tests\\UserServiceTest::createsUser",
            "status": "failed",
            "exception": "Testo\\Assert\\AssertionFailedError",
            "message": "...",
            "file": "/app/tests/UserServiceTest.php",
            "line": 42,
            "trace": ["#0 /app/tests/UserServiceTest.php:42: ..."],
            "causedBy": [{"exception": "...", "message": "...", "file": "...", "line": 1}],
            "output": [{"channel": "stdout", "content": "..."}]
        }
    ]
}
```

- `status` — the run verdict. **Gate on `"status": "passed"`**, not on `failures` being empty:
  a run can be risky with zero failures.
- `totals` — counts keyed by lowercased test status (`passed`, `failed`, `error`, `skipped`,
  `risky`, `flaky`, `cancelled`, `aborted`); zero counts are omitted. `assertions` is always
  there: the run's assertion count, the same number the terminal prints, `0` when the Assert
  plugin is off. The per-test count is the `assertions` attribute of each `<testcase>` in the
  `--log-junit` report.
- `failures` — every failed/errored test with what you need to fix it: the throwable, its
  `previous` chain (`causedBy`), a stack trace trimmed at the test boundary, and captured
  output (`stdout`, log channels): consecutive messages of one channel form one entry, a message
  written with the `c` flag is an entry of its own. `test` is the test's FQN, and
  `--filter='<test>'` reruns exactly that entry. A data-driven test is listed once per failed data set,
  its FQN ending in `:dataProvider:dataSet` (`App\Tests\UserServiceTest::createsUser:0:2`).
- `benchmarks` — present only when the run measured benchmarks (`#[Bench]`), omitted otherwise, so an
  ordinary run's payload is unchanged. One entry per benchmark test — per data set for a repeatable one,
  whose `test` is then the data-set FQN — with `iterations`, the ranked `cases`, and `diagnostics`.

```json
"benchmarks": [
    {
        "test": "App\\Bench\\SortBench::compare",
        "iterations": 10,
        "cases": [
            {"name": "shift", "place": 1, "calls": 20, "mean": 0.26, "median": 0.27, "meanDiff": 0.0,
             "medianDiff": 0.0, "rstdev": 5.6, "filteredMean": 0.26, "filteredMeanDiff": 0.0,
             "filteredRstdev": 5.6, "rejected": 0, "memory": 4096}
        ],
        "diagnostics": [{"case": "shift", "kind": "HighVariance", "severity": "warning", "reason": "…", "advice": "…"}]
    }
]
```

A case ranks by `place` (1 is fastest); times are microseconds, each `…Diff` a percentage against the
`current` case (the `#[Bench]`-marked method) as the baseline — 0.0 for it, positive for slower,
negative for faster — `rstdev` the spread as a percent of the mean, the `filtered*` trio the same with
outliers dropped, and `memory` the peak bytes per iteration.

## Selecting what to run

Every filter is repeatable; different filters combine, each narrowing further:

```
vendor/bin/testo --json --suite=Unit                              # one suite (name from testo.php)
vendor/bin/testo --json --filter=UserServiceTest                  # by name fragment
vendor/bin/testo --json --filter='UserServiceTest::createsUser'   # one test method
vendor/bin/testo --json --path=tests/Unit/UserServiceTest.php     # one file
vendor/bin/testo --json --path=tests/Unit/Service                 # one directory (no globs)
vendor/bin/testo --json --group=db --group=!slow                  # groups: OR to include, ! to exclude
vendor/bin/testo --json --type=!bench                             # types: test, inline, bench, profile
```

- `--filter` accepts `Class::method`, a FQN (class or function), a data-set FQN
  (`Class::method:0:2`, as a `failures[].test` reports it), or a bare fragment (method name,
  function name, or short class name).
- `--filter-file=<file>` runs the tests listed in the file, one address per line: the TeamCity
  `locationHint` pastes in as is (`php_qn://<file>::\Ns\Class::method:0:2`), the file part and
  data set are optional (`\Ns\Class::method`, `\Ns\function`, `\Ns\Class` for a whole case), and
  `file://<file>` takes a whole file. Names compare as exact FQNs. Use it instead of many `--filter`
  values when the command line would get too long; it joins `--filter` by OR and narrows with the
  other filters.
- `--group` matches `#[Group('name')]`; `--type` matches how the test is declared —
  `test` (`#[Test]`), `inline` (`#[TestInline]`), `bench`, `profile`. For both, values
  OR together and a `!`-prefixed value excludes; exclusion wins over inclusion.
- If the project has `#[Bench]` benchmarks, they are slow — add `--type=!bench` unless the
  task is benchmarking (see the `testo-benchmarks` skill).

## Exit code and the empty run

The exit code is 0 only for a passed run. A run that discovers **zero tests** is not green:
it reports `"status": "risky"` with `"total": 0` and exits non-zero. The usual cause is an
over-narrow filter — widen it (a typo in `--filter`, a `--path` that matches nothing, a
`--suite` name that doesn't exist in `testo.php`).

## Beyond a plain run

- Coverage (`--coverage`, `--coverage-clover=`, `--coverage-level=`, …) — see the
  `testo-coverage` skill.
- `--log-junit=`, `--log-html=` (a `.html` path → single file, anything else → directory;
  bare `--log-html` → `runtime/report`),
  `--log-report=` (the full run as a versioned JSON document — the data behind the HTML),
  `--teamcity` — reports for CI and IDEs, not for agent parsing.
- `--no-progress` — terminal output without the per-test stream (no suite, case or test lines, no
  dots): only the failure details and the final summary. Pair it with `--log-json=` for a short CI
  log; `--json`, `--teamcity` and the `--log-*` reports are unaffected.
- `--config=path/to/testo.php` when the config is not at the project root.
- In an interactive terminal the default renderer also reports the run's progress and outcome to the
  terminal itself (OSC 7501 program status, shown in the tab by terminals that support it). It is off
  for `--json`, `--teamcity`, `--quiet`, `--silent`, `--no-ansi`, `NO_COLOR` and redirected output; set
  `TESTO_TERMINAL_STATUS=0` to turn it off everywhere. A Composer script (`composer test`) on Windows
  counts as redirected output: Composer pipes it, so run `vendor/bin/testo` directly to see the status.
- Full flag list: `vendor/bin/testo --help`.
