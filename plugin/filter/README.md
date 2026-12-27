<p align="center">
    <a href="https://github.com/php-testo/testo"><img alt="TESTO"
         src="https://github.com/php-testo/.github/blob/1.x/resources/logo-full.svg?raw=true"
         style="width: 2in; display: block"
    /></a>
</p>

<p align="center">Test filtering plugin</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://php-testo.github.io)
[![Support on Boosty](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsorship&logo=Boosty&logoColor=white&color=%23F15F2C)](https://boosty.to/roxblnfk)

</div>

<br />

> [!IMPORTANT]
> ## 🪞 This is a read-only mirror.
>
> Active development of the Testo project lives in [**php-testo/testo**](https://github.com/php-testo/testo) under `plugin/filter/`. This repository is **automatically synchronized** from there on every release.
>
> File issues and pull requests in the [main monorepo](https://github.com/php-testo/testo/issues), not here.

## About

Selects which tests run on a given invocation by name patterns, test lists, paths, suites, types, dataset pointers, and groups. Powers Testo's `--filter`, `--filter-file`, `--path`, `--suite`, `--type`, and `--group` CLI flags.

## Groups

Label tests with the `#[Group]` attribute and select them with `--group`:

```php
use Testo\Filter\Group;
use Testo\Test;

#[Test]
#[Group('integration')]      // every test of this class inherits "integration"
final class OrderTest
{
    #[Group('slow')]         // groups: integration, slow
    public function importsLargeDataset(): void { /* ... */ }

    public function createsOrder(): void { /* ... */ } // groups: integration
}
```

The attribute targets classes, methods, and functions and accepts several names at once
(`#[Group('db', 'slow')]`). A test's group set is the union of all groups reachable from it:
its own method (and any overridden parent method), the test class, its parent classes, and traits.

```bash
# Run only tests in the "db" or "integration" group (OR logic)
./vendor/bin/testo run --group=db --group=integration

# Exclude a group with the "!" prefix (run everything except "slow")
./vendor/bin/testo run --group=!slow

# Combine with other filters (AND between filter types)
./vendor/bin/testo run --group=db --filter=OrderTest
```

Exclusion (`!`) takes precedence over inclusion. Group filters combine with name/path/suite/type
filters using AND logic.

## Test lists

`--filter-file` takes a file listing the tests to run, one address per line. A long list does not
fit the command line as `--filter` values (on Windows it is capped at about 32 thousand characters),
and a file has no such limit.

```text
php_qn:///app/tests/OrderTest.php::\App\Tests\OrderTest::createsOrder
/app/tests/OrderTest.php::\App\Tests\OrderTest::importsLargeDataset:0:2
\App\Tests\InvoiceTest::paysInvoice
\App\Tests\RefundTest
file:///app/tests/functions.php
```

The `php_qn://` form is the TeamCity `locationHint`, so addresses copied from a report paste in as
is. The file part is optional: without it an address matches in any file. A class address selects
its whole case, `file://` a whole file, and `:provider:dataset` one data set; several data sets of
one test add up. Names compare as exact FQNs, unlike the fragments `--filter` accepts.

The list joins `--filter` by OR and narrows with the other filters by AND. When every address names
a file and no `--filter` is given, only those files are scanned.

```bash
./vendor/bin/testo run --filter-file=failed.txt
```

## Install

```bash
composer require --dev testo/filter
```

[![PHP](https://img.shields.io/packagist/php-v/testo/filter.svg?style=flat-square&logo=php)](https://packagist.org/packages/testo/filter)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/testo/filter.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/testo/filter)
[![License](https://img.shields.io/packagist/l/testo/filter.svg?style=flat-square)](https://github.com/php-testo/testo/blob/1.x/LICENSE.md)
[![Total Downloads](https://img.shields.io/packagist/dt/testo/filter.svg?style=flat-square)](https://packagist.org/packages/testo/filter/stats)
