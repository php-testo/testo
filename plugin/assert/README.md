<p align="center">
    <a href="https://github.com/php-testo/testo"><img alt="TESTO"
         src="https://github.com/php-testo/.github/blob/1.x/resources/logo-full.svg?raw=true"
         style="width: 2in; display: block"
    /></a>
</p>

<p align="center">Assert plugin</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://php-testo.github.io)
[![Support on Boosty](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsorship&logo=Boosty&logoColor=white&color=%23F15F2C)](https://boosty.to/roxblnfk)

</div>

<br />

> [!IMPORTANT]
> ## 🪞 This is a read-only mirror.
>
> Active development of the Testo project lives in [**php-testo/testo**](https://github.com/php-testo/testo) under `plugin/assert/`. This repository is **automatically synchronized** from there on every release.
>
> File issues and pull requests in the [main monorepo](https://github.com/php-testo/testo/issues), not here.

## About

Provides Testo's assertion machinery: a fluent assertion facade, expectation lifecycle, and exception-matching helpers. Tests can describe what they expect to happen and the plugin reports the comparison result through Testo's regular pipeline.

### Custom assertions

Domain-specific checks use the public `Testo\Assert\CustomAssertion` authoring API without importing internal state. Mark the helper with `#[AssertMethod]` so failure traces are trimmed to the helper's frame.

```php
use Testo\Assert\CustomAssertion;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Common\Attribute\AssertMethod;

#[AssertMethod]
public function assertResponseMatchesSchema(Response $response): void
{
    // ... run the domain validation ...
    CustomAssertion::success($response, 'matches OpenAPI schema', 'optional context');
}

// On failure, pass the record fields...
CustomAssertion::fail(
    $response,
    'matches OpenAPI schema',
    'the rule was violated',
    'optional context',
    'optional details',
);

// ...or a prebuilt AssertionException / ComparisonFailure / custom AssertionException subclass.
CustomAssertion::failure(new AssertionException(
    value: (string) $response->getStatusCode(),
    assertion: 'matches OpenAPI schema',
    context: '',
    reason: 'the rule was violated',
    details: '',
));
```

`success()` and `fail()` require a non-empty description; `fail()` stringifies the actual value and builds a canonical `AssertionException`. `failure()` accepts only the public `AssertionException` contract (including `ComparisonFailure` and custom subclasses), records it, and throws without returning; arbitrary throwables are unsupported. Empty descriptions are rejected before history changes. A caught failure remains in history and may leave the test passed, while matching `Expect::exception()` uses normal expectation handling. `Assert::fail()` retains its existing semantics.

## Install

```bash
composer require --dev testo/assert
```

[![PHP](https://img.shields.io/packagist/php-v/testo/assert.svg?style=flat-square&logo=php)](https://packagist.org/packages/testo/assert)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/testo/assert.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/testo/assert)
[![License](https://img.shields.io/packagist/l/testo/assert.svg?style=flat-square)](https://github.com/php-testo/testo/blob/1.x/LICENSE.md)
[![Total Downloads](https://img.shields.io/packagist/dt/testo/assert.svg?style=flat-square)](https://packagist.org/packages/testo/assert/stats)
