# Changelog

## [0.2.7](https://github.com/php-testo/testo/compare/codecov-0.2.6...codecov-0.2.7) (2026-12-20)


### Features

* **codecov:** add a turbocov coverage driver ([706dc0c](https://github.com/php-testo/testo/commit/706dc0c28a044cad11dc654c9972dafab3ff9eda)), refs [#442](https://github.com/php-testo/testo/issues/442)
* **codecov:** collect branch coverage with turbocov ([9004ab9](https://github.com/php-testo/testo/commit/9004ab966bc684d388093fa4c3e084f3f6ce0569))

## [0.2.6](https://github.com/php-testo/testo/compare/codecov-0.2.5...codecov-0.2.6) (2026-11-25)


### Bug Fixes

* **codecov:** count only lines every driver reports for files no test loaded ([5b05dab](https://github.com/php-testo/testo/commit/5b05dabb7be4ad173aa90538ddb96bbfab402bf8))

## [0.2.5](https://github.com/php-testo/testo/compare/codecov-0.2.4...codecov-0.2.5) (2026-10-13)


### Features

* **codecov:** leave code marked with `@codeCoverageIgnore` out of coverage ([2e97ad3](https://github.com/php-testo/testo/commit/2e97ad364f41afa2d982f54aba9a2b9d891e04e9)), closes [#392](https://github.com/php-testo/testo/issues/392)


### Bug Fixes

* **codecov:** keep lines outside `#[Covers]` targets in the report as uncovered ([3ccf3ee](https://github.com/php-testo/testo/commit/3ccf3ee668a6267f4e533d9ea6afb46ff98122f1))
* **codecov:** leave lines without code out of coverage ([0ba88dc](https://github.com/php-testo/testo/commit/0ba88dcbf29820ad0ca40897bd2d8b6df750c6f0))
* **codecov:** report source files no test loaded ([d6f1d60](https://github.com/php-testo/testo/commit/d6f1d6048f57488bade71f07558bd90c59df1cf7)), closes [#383](https://github.com/php-testo/testo/issues/383)

## [0.2.4](https://github.com/php-testo/testo/compare/codecov-0.2.3...codecov-0.2.4) (2026-10-02)


### Bug Fixes

* **codecov:** fail the run with the path when a coverage report cannot be written ([#376](https://github.com/php-testo/testo/issues/376)) ([2ef9a5f](https://github.com/php-testo/testo/commit/2ef9a5fd69b69eaffa5d1d2821ed381aca13f719)), closes [#375](https://github.com/php-testo/testo/issues/375)
* **codecov:** leave `eval()`'d code out of coverage ([#379](https://github.com/php-testo/testo/issues/379)) ([b60fa61](https://github.com/php-testo/testo/commit/b60fa61ca47ce778f16cc1b188f355cd6b12d3a7))
* **codecov:** leave paths missing on disk out of coverage ([#380](https://github.com/php-testo/testo/issues/380)) ([580c818](https://github.com/php-testo/testo/commit/580c8182e0db8e0d7ea70575ec807fb8b39bd32e))

## [0.2.3](https://github.com/php-testo/testo/compare/codecov-0.2.2...codecov-0.2.3) (2026-09-25)


### Features

* **codecov:** let a plugin scope a test's coverage through `CoverageScope` ([#352](https://github.com/php-testo/testo/issues/352)) ([7ec3965](https://github.com/php-testo/testo/commit/7ec3965acc66487941c8de551fe343631cbde851))

## [0.2.2](https://github.com/php-testo/testo/compare/codecov-0.2.1...codecov-0.2.2) (2026-09-14)


### Bug Fixes

* **codecov:** populate branch/condition data in Clover reports ([a0a3b80](https://github.com/php-testo/testo/commit/a0a3b809b57c1d5d89c9a69fce1c8d3b4fcb8bae))


### Code Refactoring

* **codecov:** share branch aggregation between Clover and Cobertura ([a0a3b80](https://github.com/php-testo/testo/commit/a0a3b809b57c1d5d89c9a69fce1c8d3b4fcb8bae))
* **core:** mark readonly services as `#[ScopeShared]` ([#327](https://github.com/php-testo/testo/issues/327)) ([529f480](https://github.com/php-testo/testo/commit/529f480d8341f93fbbf61c7b5c4aa69b9a1158d0))

## [0.2.1](https://github.com/php-testo/testo/compare/codecov-0.2.0...codecov-0.2.1) (2026-08-27)


### Bug Fixes

* **bench:** partition the variance bands cleanly at frstdev == 10.0 ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))
* **rector:** resolve rule instances via findByContract, require rector/rector ^2.6.4 (Rector 2.6.4 dropped RectorConfig::tagged(); rectorphp/rector[#9870](https://github.com/php-testo/testo/issues/9870)) ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))
* **rector:** surface a rule setup failure as an errored data set ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))


### Code Refactoring

* **codecov:** null-coalescing assignment in CoberturaReport ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))

## [0.2.0](https://github.com/php-testo/testo/compare/codecov-0.1.12...codecov-0.2.0) (2026-08-17)


### ⚠ BREAKING CHANGES

* **codecov:** announce every coverage report that states where it wrote; added a new method `CoverageReport::info()`

### Features

* **codecov:** add --coverage-level=line|branch|path ([addbb76](https://github.com/php-testo/testo/commit/addbb76016ac5fc0b8d5473084887ab5182a967c))
* **codecov:** announce every coverage report that states where it wrote; added a new method `CoverageReport::info()` ([509aa6f](https://github.com/php-testo/testo/commit/509aa6fd942bd8018e63dd8cb45baae169a04102))
* **core:** describe a run's time with a `RunTiming` DTO instead of a bare duration ([75c2472](https://github.com/php-testo/testo/commit/75c2472c740e51c416f7d875a4d552276b828541))


### Bug Fixes

* **codecov:** keep the configured level when CLI report flags activate coverage ([addbb76](https://github.com/php-testo/testo/commit/addbb76016ac5fc0b8d5473084887ab5182a967c))
* **report:** update report type from 'phpunit-xml' to 'coverage-xml' ([0b715e0](https://github.com/php-testo/testo/commit/0b715e030c67223af9edf85f2ceb06f2e389b8ca))

## [0.1.12](https://github.com/php-testo/testo/compare/codecov-0.1.11...codecov-0.1.12) (2026-08-06)


### Features

* **core:** Add `Identity` to test context ([#271](https://github.com/php-testo/testo/issues/271)) ([f17f4ed](https://github.com/php-testo/testo/commit/f17f4ed347986f4ea857f5def3c7425bb02683db))


### Bug Fixes

* **codecov:** make per-test coverage fiber-aware ([#276](https://github.com/php-testo/testo/issues/276)) ([8d6f46d](https://github.com/php-testo/testo/commit/8d6f46d640c9befbda619831e35f14557c7eade8))

## [0.1.11](https://github.com/php-testo/testo/compare/codecov-0.1.10...codecov-0.1.11) (2026-06-21)


### Bug Fixes

* **junit:** attribute inherited tests to the concrete class ([#231](https://github.com/php-testo/testo/issues/231)) ([fe81392](https://github.com/php-testo/testo/commit/fe8139215b98d018dfc3608af01867a8d6c79df5))

## [0.1.10](https://github.com/php-testo/testo/compare/codecov-0.1.9...codecov-0.1.10) (2026-06-09)


### Bug Fixes

* **codecov:** detect Xdebug coverage mode via xdebug_info('mode') ([703f9ca](https://github.com/php-testo/testo/commit/703f9ca54d29d15add1a32733a4964f81e4d3f89))

## [0.1.9](https://github.com/php-testo/testo/compare/codecov-0.1.8...codecov-0.1.9) (2026-06-07)


### Bug Fixes

* **codecov:** enforce --coverage driver requirement during configuration ([1e143d3](https://github.com/php-testo/testo/commit/1e143d309b1cd24b2fccf6c0db39c03c1b30e0a1))

## [0.1.8](https://github.com/php-testo/testo/compare/codecov-0.1.7...codecov-0.1.8) (2026-06-07)


### Code Refactoring

* **messenger:** Move messenger into Core ([0ac2728](https://github.com/php-testo/testo/commit/0ac272898b9e24e240f1e301573c8102abbc2ce0))

## [0.1.7](https://github.com/php-testo/testo/compare/codecov-0.1.6...codecov-0.1.7) (2026-06-06)


### Features

* **coverage:** add CLI flags for Clover, Cobertura, and XML coverage reports ([#204](https://github.com/php-testo/testo/issues/204)) ([f87365b](https://github.com/php-testo/testo/commit/f87365bacb1e1dab1f909258b698b28236f48bb1))

## [0.1.6](https://github.com/php-testo/testo/compare/codecov-0.1.5...codecov-0.1.6) (2026-05-29)


### Bug Fixes

* **codecov:** collect per-data-set coverage from MultipleResult child results ([b287f91](https://github.com/php-testo/testo/commit/b287f91d6e8e019a7e8566c6905c20dad0393c23))
* **data:** accumulate data sets across all provider attributes instead of keeping only the last ([b287f91](https://github.com/php-testo/testo/commit/b287f91d6e8e019a7e8566c6905c20dad0393c23))

## [0.1.5](https://github.com/php-testo/testo/compare/codecov-0.1.4...codecov-0.1.5) (2026-05-13)


### Bug Fixes

* **coverage:** Check for Xdebug coverage mode before initializing driver ([5254038](https://github.com/php-testo/testo/commit/52540384e80dde58697007c4ee42925f72b70b7b))

## [0.1.4](https://github.com/php-testo/testo/compare/codecov-0.1.3...codecov-0.1.4) (2026-05-07)


### Code Refactoring

* **codecov:** Enable covering Inline tests by default again ([4b9bc47](https://github.com/php-testo/testo/commit/4b9bc47491a6b448ae6042986a615f46429f035c))

## [0.1.3](https://github.com/php-testo/testo/compare/codecov-0.1.2...codecov-0.1.3) (2026-05-07)


### Code Refactoring

* **codecov:** Stop covering Inline tests by default because of [#159](https://github.com/php-testo/testo/issues/159) ([94ac94c](https://github.com/php-testo/testo/commit/94ac94c5ce146b08cc1f461e5bb907addb17d620))

## [0.1.2](https://github.com/php-testo/testo/compare/codecov-0.1.1...codecov-0.1.2) (2026-05-02)


### Bug Fixes

* **composer:** Switch testo/* requires from `^1.0@dev` to `0.1 - 1` ([403768f](https://github.com/php-testo/testo/commit/403768f9058cf09bca8c823f76e64530e31e1dc4))

## [0.1.1](https://github.com/php-testo/testo/compare/codecov-0.1.0...codecov-0.1.1) (2026-05-02)


### Code Refactoring

* **codecov:** Move Codecov plugin in a separated repository ([63983b1](https://github.com/php-testo/testo/commit/63983b13b811a50ddbe5dfbbca3630105d75700d))
* Normalize Test Suite naming ([9fd0cd3](https://github.com/php-testo/testo/commit/9fd0cd33f1ce6e6a49332be53d98bf6f78a15217))
