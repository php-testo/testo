# Changelog

## [0.1.10](https://github.com/php-testo/testo/compare/repeat-0.1.9...repeat-0.1.10) (2026-12-20)


### Features

* **messenger:** support per-message channel flags in core and terminal output ([0ab0415](https://github.com/php-testo/testo/commit/0ab0415d9b0c7eb67373da16a0799aabf47ecc4b))
* **repeat:** write the status line as a stream, so it is never split into lines ([0ab0415](https://github.com/php-testo/testo/commit/0ab0415d9b0c7eb67373da16a0799aabf47ecc4b)), refs [#458](https://github.com/php-testo/testo/issues/458)

## [0.1.9](https://github.com/php-testo/testo/compare/repeat-0.1.8...repeat-0.1.9) (2026-08-06)


### Features

* **core:** Add `Identity` to test context ([#271](https://github.com/php-testo/testo/issues/271)) ([f17f4ed](https://github.com/php-testo/testo/commit/f17f4ed347986f4ea857f5def3c7425bb02683db))

## [0.1.8](https://github.com/php-testo/testo/compare/repeat-0.1.7...repeat-0.1.8) (2026-06-07)


### Code Refactoring

* **messenger:** Move messenger into Core ([0ac2728](https://github.com/php-testo/testo/commit/0ac272898b9e24e240f1e301573c8102abbc2ce0))

## [0.1.7](https://github.com/php-testo/testo/compare/repeat-0.1.6...repeat-0.1.7) (2026-06-06)


### Features

* **core:** aggregate run statistics via Summary DTO and show assertions ([cd20c42](https://github.com/php-testo/testo/commit/cd20c42e034376721c820dc34d628ba5c1598f63))


### Bug Fixes

* **repeat:** ensure log messages end with a newline for clarity ([a549ce7](https://github.com/php-testo/testo/commit/a549ce7a68cacace7a507f599cb5cc0e34d7e014))


### Code Refactoring

* **testing:** update TestRunner namespace from Traits to Helper ([14ebce3](https://github.com/php-testo/testo/commit/14ebce3a0191f82e8dbf5ae145dd3c435ef64fd0))

## [0.1.6](https://github.com/php-testo/testo/compare/repeat-0.1.5...repeat-0.1.6) (2026-06-02)


### Features

* **repeat:** integrate Messenger into RepeatInterceptor ([fe12ad5](https://github.com/php-testo/testo/commit/fe12ad5b038351d5b4f35de286795caffc2a1b59))

## [0.1.5](https://github.com/php-testo/testo/compare/repeat-0.1.4...repeat-0.1.5) (2026-05-11)


### Documentation

* **repeat:** Clarify documentation for Repeat class and parameters ([2544390](https://github.com/php-testo/testo/commit/25443909fb6f309b61d921796b63d51585d35908))

## [0.1.4](https://github.com/php-testo/testo/compare/repeat-0.1.3...repeat-0.1.4) (2026-05-11)


### Features

* **repeat:** Add `maxFailures` option ([#114](https://github.com/php-testo/testo/issues/114)) ([b250922](https://github.com/php-testo/testo/commit/b250922567a47337ce47f4e6f7431b95d56c9179))

## [0.1.3](https://github.com/php-testo/testo/compare/repeat-0.1.2...repeat-0.1.3) (2026-05-02)


### Code Refactoring

* Normalize branch-aliases ([6fd048c](https://github.com/php-testo/testo/commit/6fd048c31fa46080c68aad61f518fb4bf564e8b9))

## [0.1.2](https://github.com/php-testo/testo/compare/repeat-0.1.1...repeat-0.1.2) (2026-05-02)


### Documentation

* **repeat:** Update README with project details and usage instructions ([eac870d](https://github.com/php-testo/testo/commit/eac870df54d381ad181b94af855c56acd4fdc895))

## [0.1.1](https://github.com/php-testo/testo/compare/repeat-0.1.0...repeat-0.1.1) (2026-05-02)


### Code Refactoring

* **repeat:** Move Repeat plugin in a separated repository ([a3bf466](https://github.com/php-testo/testo/commit/a3bf466a5ed743e747718f64d95f139557b311f0))
