# Changelog

## [0.10.63](https://github.com/php-testo/testo/compare/0.10.62...0.10.63) (2026-12-20)


### Features

* **codecov:** add a turbocov coverage driver ([706dc0c](https://github.com/php-testo/testo/commit/706dc0c28a044cad11dc654c9972dafab3ff9eda)), refs [#442](https://github.com/php-testo/testo/issues/442)
* **codecov:** collect branch coverage with turbocov ([9004ab9](https://github.com/php-testo/testo/commit/9004ab966bc684d388093fa4c3e084f3f6ce0569))
* **messenger:** support per-message channel flags in core and terminal output ([0ab0415](https://github.com/php-testo/testo/commit/0ab0415d9b0c7eb67373da16a0799aabf47ecc4b))
* **repeat:** write the status line as a stream, so it is never split into lines ([0ab0415](https://github.com/php-testo/testo/commit/0ab0415d9b0c7eb67373da16a0799aabf47ecc4b)), refs [#458](https://github.com/php-testo/testo/issues/458)
* **report:** apply channel flags in the HTML report ([71c5144](https://github.com/php-testo/testo/commit/71c514459ef33281fdac65ffe2423e9b11829a15)), refs [#458](https://github.com/php-testo/testo/issues/458)
* **report:** apply channel flags in the JSON report ([aa02dd3](https://github.com/php-testo/testo/commit/aa02dd374c0a2714fe27625aaf0ae379f0412835)), refs [#458](https://github.com/php-testo/testo/issues/458)

## [0.10.62](https://github.com/php-testo/testo/compare/0.10.61...0.10.62) (2026-11-25)


### Bug Fixes

* **codecov:** count only lines every driver reports for files no test loaded ([5b05dab](https://github.com/php-testo/testo/commit/5b05dabb7be4ad173aa90538ddb96bbfab402bf8))
* **core:** require `ext-filter` and keep `false` out of environment versions ([a043bd4](https://github.com/php-testo/testo/commit/a043bd4dc0fca379dfd729ca689ff06694e9300c))
* **skills:** narrow the `testo-run-tests` activation condition ([#453](https://github.com/php-testo/testo/issues/453)) ([63203d1](https://github.com/php-testo/testo/commit/63203d18fc1fc33a4f71746d31329bd379d4df41)), closes [#451](https://github.com/php-testo/testo/issues/451)

## [0.10.61](https://github.com/php-testo/testo/compare/0.10.60...0.10.61) (2026-11-23)


### Bug Fixes

* **rector:** convert an anonymous class on a project `TestCase` base ([1ede727](https://github.com/php-testo/testo/commit/1ede7273faf313a4598a938513f86f63fee6e3e8)), closes [#428](https://github.com/php-testo/testo/issues/428)
* **rector:** drop `#[\Override]` from a project-base subclass method only PHPUnit declares ([8bfa0fe](https://github.com/php-testo/testo/commit/8bfa0fe2f60d36bcb1ebdf6f38c1118ca36f5861))
* **skills:** quote the `testo-run-tests` description so its frontmatter is valid YAML ([#446](https://github.com/php-testo/testo/issues/446)) ([11e2d1a](https://github.com/php-testo/testo/commit/11e2d1a937611aab9ece43c98b0d9c972349572b))


### Documentation

* add the Agent Skills section to README ([9bfe224](https://github.com/php-testo/testo/commit/9bfe224fe0d0d96e064976acea769e926adf51f1))

## [0.10.60](https://github.com/php-testo/testo/compare/0.10.59...0.10.60) (2026-11-19)


### Features

* **cli:** add `--no-progress` flag to hide test progress ([#435](https://github.com/php-testo/testo/issues/435)) ([d994276](https://github.com/php-testo/testo/commit/d994276d745c3772a34e6a52900f6b5ba864ffb6)), closes [#433](https://github.com/php-testo/testo/issues/433)


### Bug Fixes

* **core:** keep `InterceptorOptions` order constants within 32-bit int ([ca9956d](https://github.com/php-testo/testo/commit/ca9956d93a444d50f749707ba6a18679c4205a3d)), closes [#418](https://github.com/php-testo/testo/issues/418)
* **core:** keep messages an interceptor attached to the test result ([#437](https://github.com/php-testo/testo/issues/437)) ([3097d72](https://github.com/php-testo/testo/commit/3097d724b18c8d31c751ae55b854b6687ee35345))
* **error-handler:** log unhandled errors and stack verdicts through the messenger ([#436](https://github.com/php-testo/testo/issues/436)) ([548a7c8](https://github.com/php-testo/testo/commit/548a7c8bd3cc768c048d91e47da46478d9fbf91a))
* **output:** compute terminal progress shares in float ([98ebeb7](https://github.com/php-testo/testo/commit/98ebeb7fdcf7a5e6c72d5a0df0abcad3e9e580a2))
* **rector:** convert `parent::` skip and expectation calls instead of dropping them ([a43fe0c](https://github.com/php-testo/testo/commit/a43fe0c5555529e9a9ce119b9980a5275da82f1c))
* **rector:** rewrite `parent::` calls in an anonymous class detached from `TestCase` ([a43fe0c](https://github.com/php-testo/testo/commit/a43fe0c5555529e9a9ce119b9980a5275da82f1c)), closes [#410](https://github.com/php-testo/testo/issues/410) [#411](https://github.com/php-testo/testo/issues/411)


### Documentation

* **skills:** document the interceptor order for event-loop and coroutine plugins ([#439](https://github.com/php-testo/testo/issues/439)) ([568adce](https://github.com/php-testo/testo/commit/568adce47b3a43ee7b85d6399bdeb712b48acbfd))

## [0.10.59](https://github.com/php-testo/testo/compare/0.10.58...0.10.59) (2026-11-17)


### Features

* **core:** announce the located suites with `TestSuitesLocated` before the first suite runs ([f697064](https://github.com/php-testo/testo/commit/f6970640c7cef500746eaf6b1b91ddebb1f1ff05))
* **output:** report terminal program status (OSC 7501) for `run` and `init` ([bd251a4](https://github.com/php-testo/testo/commit/bd251a429788c8be3b76378d2f129d056db8ed5d)), closes [#413](https://github.com/php-testo/testo/issues/413)


### Bug Fixes

* **core:** hand suite locator results on as a list ([a0eb45f](https://github.com/php-testo/testo/commit/a0eb45f3c4ea10bb4fd26657066ad5a2dcaf5a7d))
* **output:** treat `--silent` as quiet, so it turns the terminal status off ([d1ec71d](https://github.com/php-testo/testo/commit/d1ec71d04799514e5b04dc3bddad6088d1907e9a))

## [0.10.58](https://github.com/php-testo/testo/compare/0.10.57...0.10.58) (2026-11-17)


### Features

* **rector:** drop `#[AssertMethod]` when converting to PHPUnit ([d8de3ea](https://github.com/php-testo/testo/commit/d8de3ead2c5ecd381838ee83587a4af9915e887d))
* **rector:** mark custom assertion helpers with `#[AssertMethod]` ([d8de3ea](https://github.com/php-testo/testo/commit/d8de3ead2c5ecd381838ee83587a4af9915e887d))


### Bug Fixes

* **output:** trim the stack trace at a function marked with `#[AssertMethod]` ([bc6a75a](https://github.com/php-testo/testo/commit/bc6a75a619f96f52d7890184607ec66af6dcb143))
* **rector:** bind named arguments in exception expectations and test attributes ([963b837](https://github.com/php-testo/testo/commit/963b8374a4e9e43fc3948c8c44e0d643d8ac8aab))
* **rector:** bind named assertion arguments by PHPUnit parameter names ([9766dc6](https://github.com/php-testo/testo/commit/9766dc6a5e38961385c6ae7606d7bbb6bebbe9e1))
* **rector:** leave custom assertion methods unchanged ([ba6e4c5](https://github.com/php-testo/testo/commit/ba6e4c5f4e23bfa82834953834fbf2c6b87b72ac)), closes [#390](https://github.com/php-testo/testo/issues/390)
* **tokenizer:** count only real brace tokens when locating a declaration's end ([#409](https://github.com/php-testo/testo/issues/409)) ([38692ec](https://github.com/php-testo/testo/commit/38692ec3e59a8fbddce305a9132c62eedde2f9e1))

## [0.10.57](https://github.com/php-testo/testo/compare/0.10.56...0.10.57) (2026-11-15)


### Features

* **error-handler:** add `#[ExpectErrorHandlerChange]` ([4cb0fc4](https://github.com/php-testo/testo/commit/4cb0fc438dd3b27a84e649859906e1f19d4aa01d))
* **error-handler:** add `#[WithoutErrorHandler]` to opt a test out of the plugin ([49aaa3d](https://github.com/php-testo/testo/commit/49aaa3da49675f713d167e90f9bbfaf29a2bdcf7))
* **error-handler:** add the error-handler plugin capturing PHP errors per test ([#73](https://github.com/php-testo/testo/issues/73)) ([f5d0052](https://github.com/php-testo/testo/commit/f5d00520df75aa137ac5a17105861acc9c31aad5))
* **error-handler:** forward errors to the previous handler and police the handler stack per test ([4cb0fc4](https://github.com/php-testo/testo/commit/4cb0fc438dd3b27a84e649859906e1f19d4aa01d))
* **error-handler:** register the plugin by default when the package is installed ([50d4ddd](https://github.com/php-testo/testo/commit/50d4ddd50820307573d7d738da0fa537e8017bf0))


### Bug Fixes

* **bridge-rector:** support Rector 2.8 ([c389900](https://github.com/php-testo/testo/commit/c389900d2bb7c7a9b05d78eaf4051634fc30d36c))


### Documentation

* add the OpenIDE Marketplace plugin link to README ([#406](https://github.com/php-testo/testo/issues/406)) ([5669639](https://github.com/php-testo/testo/commit/5669639d795e0ebdca938dcf2c084d970b76ca14))
* fix the downloads badge label ([a987667](https://github.com/php-testo/testo/commit/a98766726d68511f521e37118f144d54d0e25fdb))
* **skills:** add the testo-php-errors skill ([d0e5058](https://github.com/php-testo/testo/commit/d0e505874d7026cc953badc40265cbb97dd26c98))
* **spec:** add a spec for regrouping skills by direction ([316cc10](https://github.com/php-testo/testo/commit/316cc105f28a424b55e579d05cb0d25a472d6462))

## [0.10.56](https://github.com/php-testo/testo/compare/0.10.55...0.10.56) (2026-10-13)


### Features

* **codecov:** leave code marked with `@codeCoverageIgnore` out of coverage ([2e97ad3](https://github.com/php-testo/testo/commit/2e97ad364f41afa2d982f54aba9a2b9d891e04e9)), closes [#392](https://github.com/php-testo/testo/issues/392)


### Bug Fixes

* **codecov:** keep lines outside `#[Covers]` targets in the report as uncovered ([3ccf3ee](https://github.com/php-testo/testo/commit/3ccf3ee668a6267f4e533d9ea6afb46ff98122f1))
* **codecov:** report source files no test loaded ([d6f1d60](https://github.com/php-testo/testo/commit/d6f1d6048f57488bade71f07558bd90c59df1cf7)), closes [#383](https://github.com/php-testo/testo/issues/383)
* **core:** keep files excluded by FinderConfig out of found files ([2ada185](https://github.com/php-testo/testo/commit/2ada185cfb9fd9d91ce4ea6e77e35903d84eb22a))
* **core:** match FinderConfig excludes regardless of letter case and symlinks ([ee71e55](https://github.com/php-testo/testo/commit/ee71e55374a3ff98cdfb09f18e75b4be57340d13))
* **core:** skip entries without a real path in the FinderConfig exclude filter ([5d95b16](https://github.com/php-testo/testo/commit/5d95b168e0ca6fed0df413def34b888ecd41b975))
* **tokenizer:** stop reading keyword arguments and members named `function` as declarations ([#388](https://github.com/php-testo/testo/issues/388)) ([ea0d82f](https://github.com/php-testo/testo/commit/ea0d82f0693f65693bd49eca6b0eab62810652bd))


### Performance Improvements

* **core:** stop descending into directories excluded by FinderConfig ([ad2c51b](https://github.com/php-testo/testo/commit/ad2c51b865ef2134fdf8f1cee9c19b7825058a49))


### Documentation

* **skills:** document how FinderConfig includes and excludes interact ([4cd1770](https://github.com/php-testo/testo/commit/4cd177034a015d36d5000928250dff668a68cf8b))


### Dependencies

* Bump structarmed to ^0.19 ([#381](https://github.com/php-testo/testo/issues/381)) ([6d2dba5](https://github.com/php-testo/testo/commit/6d2dba5cb84134c8eda26c5202a70be8c9dfa00d))

## [0.10.55](https://github.com/php-testo/testo/compare/0.10.54...0.10.55) (2026-10-02)


### Bug Fixes

* **codecov:** fail the run with the path when a coverage report cannot be written ([#376](https://github.com/php-testo/testo/issues/376)) ([2ef9a5f](https://github.com/php-testo/testo/commit/2ef9a5fd69b69eaffa5d1d2821ed381aca13f719)), closes [#375](https://github.com/php-testo/testo/issues/375)
* **lifecycle:** keep the test failure when a lifecycle hook throws ([#378](https://github.com/php-testo/testo/issues/378)) ([c9f3439](https://github.com/php-testo/testo/commit/c9f343953aa00e03c0bfedcbc91efff8fa1d1160))

## [0.10.54](https://github.com/php-testo/testo/compare/0.10.53...0.10.54) (2026-09-29)


### Features

* **bridge-rector:** import Testo, Mockery and Double names in the polish set ([086bddb](https://github.com/php-testo/testo/commit/086bddb02b4df26803f01c0056f5556460e99829))
* **double:** report ambiguous expectations on an already failed test ([2435f56](https://github.com/php-testo/testo/commit/2435f56632a43732cdbde2872b97799ac80f3744))


### Bug Fixes

* **bridge-rector:** drop parent calls to PHPUnit hooks ([803210c](https://github.com/php-testo/testo/commit/803210cd6adfba71d8da9704c2b6d5feae29f606))
* **bridge-rector:** skip test classes on a PHPUnit base from vendor ([421881b](https://github.com/php-testo/testo/commit/421881bcd5cbc3fb79ba7efffd6dbec54930bf86))


### Documentation

* **skills:** ask before reusing a branch or narrowing CI in the migration skill ([81b5d05](https://github.com/php-testo/testo/commit/81b5d05e58fdd3afd80aea114cb17e419ddd5ff1))


### Dependencies

* Bump boundwize/structarmed version to ^0.18.0 ([#371](https://github.com/php-testo/testo/issues/371)) ([ecfde34](https://github.com/php-testo/testo/commit/ecfde34fcf69ef3cfc21f0f98aed2e27b9add316))
* **double:** bump jasonmccreary/double to ^1.0 ([#373](https://github.com/php-testo/testo/issues/373)) ([2435f56](https://github.com/php-testo/testo/commit/2435f56632a43732cdbde2872b97799ac80f3744))

## [0.10.53](https://github.com/php-testo/testo/compare/0.10.52...0.10.53) (2026-09-26)


### Features

* **assert:** add `notStartsWith()` and `notEndsWith()` to string assertions ([6dbfb21](https://github.com/php-testo/testo/commit/6dbfb21c36f8b379fd5500bdd1063ca6e481ccbb))
* **assert:** add allInstanceOf() to iterable assertions ([54be32c](https://github.com/php-testo/testo/commit/54be32cc5bbba36eda6b362365ac6f76ff48421f))
* **assert:** add Assert::bool() and Assert::callable() heads ([0e7ab60](https://github.com/php-testo/testo/commit/0e7ab6041212c822cb05aff9bb0166775f2b7b75))
* **assert:** add comparison modifiers to the string assertions ([2dab6fd](https://github.com/php-testo/testo/commit/2dab6fd5e9b9ef61648be88f5dc0e283c9bb25e0))
* **assert:** add matchesPattern() and notMatchesPattern() to string assertions ([f0b2633](https://github.com/php-testo/testo/commit/f0b263301a29d4624481d90e0ceed18251b959a3))
* **assert:** add startsWith() and endsWith() to string assertions ([03f3ec4](https://github.com/php-testo/testo/commit/03f3ec46ea0b5ec24e5b68a509b0ee2f95fd2189))
* **assert:** add static and return type checks to callable assertions ([c9b0624](https://github.com/php-testo/testo/commit/c9b0624dd127b55c113d9f0f62314da17cb5f3b7))
* **assert:** compare whole strings with `same()` and `notSame()` ([00bd1ba](https://github.com/php-testo/testo/commit/00bd1ba2102b0dc1c8e4e204b740c3eb9ec9fa80))
* **bridge-rector:** add the testo-shift set for deprecated Testo API ([c7712e8](https://github.com/php-testo/testo/commit/c7712e80c2487013ae441ed2f778922ae358739f))
* **bridge-rector:** convert assertContainsOnlyInstancesOf to allInstanceOf() ([2384981](https://github.com/php-testo/testo/commit/238498141301105f9fb4495b11b21f201ea2bcab))
* **bridge-rector:** convert bool and callable type assertions ([9942755](https://github.com/php-testo/testo/commit/99427552c3970c00e96622553238c26ce7abb112))
* **bridge-rector:** convert PHPUnit regular-expression assertions to Testo ([9804057](https://github.com/php-testo/testo/commit/980405731952e63997d465f8a1e8acf1a89d6e54))
* **bridge-rector:** convert the string assertions that ignore case, line endings or whitespace ([76a99c5](https://github.com/php-testo/testo/commit/76a99c5f9438bdf536d4d490a6dcda69c55f987a))
* **bridge-rector:** drop redundant #[Test] from traits in testo-polish ([f201cac](https://github.com/php-testo/testo/commit/f201cac1a90a9f0a847478137e81e04863bf9265))
* **json:** report the assertion count in `totals` ([e6f2ff4](https://github.com/php-testo/testo/commit/e6f2ff43e445937b8395957951d549be623f93dd))
* **junit:** carry the exact test status as `testo:status` ([ba9f2d2](https://github.com/php-testo/testo/commit/ba9f2d2a11a15e323c5de49074a084509e06f341))
* **junit:** report retried attempts as Surefire flaky and rerun elements ([5c1ba86](https://github.com/php-testo/testo/commit/5c1ba864743a120cefa225a65536ddd463247325))
* **junit:** ship XML schemas for the report ([5c417cf](https://github.com/php-testo/testo/commit/5c417cf91de4164362a8dc37625c1cc5c4a49a65))
* **junit:** stamp suites with `timestamp` and `hostname` ([0452b76](https://github.com/php-testo/testo/commit/0452b76322a22ec9d1c180d03189b2c3cb26d206))
* **junit:** write captured test output to `<system-out>` and `<system-err>` ([086fefa](https://github.com/php-testo/testo/commit/086fefaafca1c4b821654c46e2ddfa4d35724f12))
* **junit:** write the assertion count on testcases, suites and the root ([227822d](https://github.com/php-testo/testo/commit/227822d8b7b53f92feaaa922c5b5553f0185e95e))
* **junit:** write the class declaration line on Test Case suites ([13b5538](https://github.com/php-testo/testo/commit/13b55380ab96628ad702fddc3cd299bdc74bbd69))
* **skills:** carry phpunit.xml settings over and compare JUnit reports per test method ([3f71ce6](https://github.com/php-testo/testo/commit/3f71ce623bc33b2fd14974daceb42a49dd785709))


### Bug Fixes

* **bridge-rector:** let converted with() accept extra call arguments like PHPUnit ([662e6e5](https://github.com/php-testo/testo/commit/662e6e5f05428a7f8110ddfdffa56077934ba8f9))
* **bridge-rector:** run the phpunit-to-testo set serially ([ca813ee](https://github.com/php-testo/testo/commit/ca813ee8a7e561d4f20818fefc76cb0cf31dfc9e))
* **junit:** cut failure traces at the test function like the terminal ([accf392](https://github.com/php-testo/testo/commit/accf392006a765709c5e948ac1779f1e5cdc7092))
* **junit:** keep the report well-formed when text carries control bytes or broken UTF-8 ([a88fe81](https://github.com/php-testo/testo/commit/a88fe8127ea1ff1e909002001deed49c8e2aeab3))
* **skills:** cut scan-residuals false positives and flag PHPUnit leftovers ([b145f4d](https://github.com/php-testo/testo/commit/b145f4dad8f1fd9d5fcfc0f3420b01404ed9dbd8))


### Documentation

* **bridge-rector:** map the newly converted assertions in the migration skill ([d75ace5](https://github.com/php-testo/testo/commit/d75ace58876901c18feb050f03562a2ff3079d2a))
* **skills:** add a testo-polish pass to the migration skill ([8fa48b1](https://github.com/php-testo/testo/commit/8fa48b107cfb6ba1db7469940bee5db8fee9a085))
* **skills:** cover vendor bases, CI and PHPUnit leftovers in the migration skill ([a8cbbc6](https://github.com/php-testo/testo/commit/a8cbbc62114120b5a09536cc2dfefe32073e5b91))
* **skills:** show where the assertion count is reported ([4a92588](https://github.com/php-testo/testo/commit/4a92588bc68a78373c0e9d8db44e4fa2b198c2a2))


### Code Refactoring

* **assert:** rename the regex checks to `matchesRegex()` and deprecate `withMessagePattern()` ([fec5525](https://github.com/php-testo/testo/commit/fec5525bfad842c10017b1d295a71534fab7213d))

## [0.10.52](https://github.com/php-testo/testo/compare/0.10.51...0.10.52) (2026-09-25)


### Features

* **skills:** import names in the generated Rector migration config ([38d3df0](https://github.com/php-testo/testo/commit/38d3df01e619dd5f6aebf5658b1b660036bc1e53))


### Bug Fixes

* **bench:** keep the benchmark result when the verdict fails ([#357](https://github.com/php-testo/testo/issues/357)) ([949a6ed](https://github.com/php-testo/testo/commit/949a6edd06b2ef59905720e2415a74100a9ce31b))
* **data:** resolve a DataProvider method against the class the test runs in ([2886af7](https://github.com/php-testo/testo/commit/2886af7c40a32d57544d8bc4489d918188847b68))
* **json:** address a benchmark data set by its identity FQN ([ebb2358](https://github.com/php-testo/testo/commit/ebb2358726b5031c850ba9ce0f8341ac1c233f0d))
* **json:** address a failed data set by its identity FQN ([273a7f7](https://github.com/php-testo/testo/commit/273a7f7881893f60a9b27893ef2ed7685a1d3b6d))
* **json:** list aborted tests under failures ([d408e67](https://github.com/php-testo/testo/commit/d408e67a2b1bc8c66585d93b0d3ad59d7a912689))
* **json:** list each failed data set of a data-driven test ([c48aacf](https://github.com/php-testo/testo/commit/c48aacfdacbcef6180a4bf97904afe66f4c099e3))
* **terminal:** report a data-driven test that broke before its first data set ([d408e67](https://github.com/php-testo/testo/commit/d408e67a2b1bc8c66585d93b0d3ad59d7a912689))
* **testing:** name the missing test instead of calling it in TestRunner::runTest() ([f431c23](https://github.com/php-testo/testo/commit/f431c23750b4a314b55d7addf33c708eacca23fe))


### Documentation

* **skills:** cover inherited tests, trait aliases and the test count in the migration skill ([38d3df0](https://github.com/php-testo/testo/commit/38d3df01e619dd5f6aebf5658b1b660036bc1e53))

## [0.10.51](https://github.com/php-testo/testo/compare/0.10.50...0.10.51) (2026-09-25)


### Features

* **codecov:** let a plugin scope a test's coverage through `CoverageScope` ([#352](https://github.com/php-testo/testo/issues/352)) ([7ec3965](https://github.com/php-testo/testo/commit/7ec3965acc66487941c8de551fe343631cbde851))


### Bug Fixes

* **skills:** let the Rector scaffolder take several sets and find them in the flattened `config/` ([5a0e99e](https://github.com/php-testo/testo/commit/5a0e99ebfffa08709605428a63ea82ae684d992a))


### Documentation

* **skills:** document the mock sets ([#351](https://github.com/php-testo/testo/issues/351)) ([5a0e99e](https://github.com/php-testo/testo/commit/5a0e99ebfffa08709605428a63ea82ae684d992a))
* update codecov badge link ([4aba688](https://github.com/php-testo/testo/commit/4aba68824c29df29a47f11b37bf45f2220d43203))

## [0.10.50](https://github.com/php-testo/testo/compare/0.10.49...0.10.50) (2026-09-21)


### Bug Fixes

* **core:** announce messenger events on the dispatcher of the open container scope ([#347](https://github.com/php-testo/testo/issues/347)) ([a53fe83](https://github.com/php-testo/testo/commit/a53fe83353a1a984e313fbb949b1d0d6a9a27efd))

## [0.10.49](https://github.com/php-testo/testo/compare/0.10.48...0.10.49) (2026-09-19)


### Features

* **bridge-rector:** convert `#[Skip]` in all three directions ([#340](https://github.com/php-testo/testo/issues/340)) ([6168dca](https://github.com/php-testo/testo/commit/6168dca93cd949c60de4214274b8a348d2939f48))
* **core:** flag a test as skipped on its definition ([19638da](https://github.com/php-testo/testo/commit/19638da85d21481af141021b2f8784068600356a))
* **skip:** add `#[Skip]` attribute to skip tests declaratively ([#314](https://github.com/php-testo/testo/issues/314)) ([19638da](https://github.com/php-testo/testo/commit/19638da85d21481af141021b2f8784068600356a))

## [0.10.48](https://github.com/php-testo/testo/compare/0.10.47...0.10.48) (2026-09-17)


### Documentation

* **skills:** drop the `llms.txt` pointers, the skills are the API reference ([28f8d95](https://github.com/php-testo/testo/commit/28f8d95703fdc943015ad5df35c52cb1101b0299))
* **skills:** place test-declared classes and prefer hand-written doubles ([1af946b](https://github.com/php-testo/testo/commit/1af946b7717959c9751842d3ea908347768fd2be))


### Dependencies

* **double:** bumb jasonmccreary/double to ^0.10.0 ([#342](https://github.com/php-testo/testo/issues/342)) ([6b87433](https://github.com/php-testo/testo/commit/6b87433004ec92673b42b311361e037d11968f6b))

## [0.10.47](https://github.com/php-testo/testo/compare/0.10.46...0.10.47) (2026-09-14)


### Features

* **bridge-double:** add the Double test-double bridge ([#298](https://github.com/php-testo/testo/issues/298)) ([6c4d415](https://github.com/php-testo/testo/commit/6c4d4159f241b5088b6db44c7ec0fd900d0292b1))
* **bridge-double:** support Double 0.8.0 ([de046dd](https://github.com/php-testo/testo/commit/de046dd82ccfc688bc7910944b2a35366d1ee8d2))
* **bridge-rector:** convert PHPUnit mocks onto the Double bridge ([#332](https://github.com/php-testo/testo/issues/332)) ([de046dd](https://github.com/php-testo/testo/commit/de046dd82ccfc688bc7910944b2a35366d1ee8d2))
* **testing:** add `PluginTester` for asserting a plugin's wiring ([6c4d415](https://github.com/php-testo/testo/commit/6c4d4159f241b5088b6db44c7ec0fd900d0292b1))


### Bug Fixes

* **cs:** check plugin and bridge sources by expanding wildcard include paths ([66488de](https://github.com/php-testo/testo/commit/66488dec0d42285203a21dff18e4e0698e71778c))
* **rector:** keep node position when stripping class-level #[Test] ([f887f5d](https://github.com/php-testo/testo/commit/f887f5dbdec7ad54484dab9bdd0f87e46650a986))


### Documentation

* **skills:** add an Infection toolchain pre-flight to `testo-mutation-testing` ([53b897e](https://github.com/php-testo/testo/commit/53b897e40344178ef2b026367ab318515f23f436))


### Code Refactoring

* **core:** mark readonly services as `#[ScopeShared]` ([#327](https://github.com/php-testo/testo/issues/327)) ([529f480](https://github.com/php-testo/testo/commit/529f480d8341f93fbbf61c7b5c4aa69b9a1158d0))

## [0.10.46](https://github.com/php-testo/testo/compare/0.10.45...0.10.46) (2026-09-07)


### Features

* **core:** Add SuiteLocatorInterceptor pipeline ([#321](https://github.com/php-testo/testo/issues/321)) ([596f5f2](https://github.com/php-testo/testo/commit/596f5f2c1cea45137ab59950c0c7488cca56d108))


### Bug Fixes

* **filter:** match --path by containment instead of a prefix glob ([596f5f2](https://github.com/php-testo/testo/commit/596f5f2c1cea45137ab59950c0c7488cca56d108))
* **output:** keep nested runs' terminal output off the --json/--teamcity stdout ([e27baaa](https://github.com/php-testo/testo/commit/e27baaa6918ea9e9ee419cf9580a51751a4f5c08))
* **teamcity:** emit `testStarted` when the test body begins ([#320](https://github.com/php-testo/testo/issues/320)) ([e27baaa](https://github.com/php-testo/testo/commit/e27baaa6918ea9e9ee419cf9580a51751a4f5c08))


### Performance Improvements

* **core:** Optimize TestDefinitions ([#318](https://github.com/php-testo/testo/issues/318)) ([e320409](https://github.com/php-testo/testo/commit/e32040931f8cd655d0cf7f560c53bb611edb93be))


### Code Refactoring

* **core:** promote prefilled case members in the finders instead of scanning methods ([e320409](https://github.com/php-testo/testo/commit/e32040931f8cd655d0cf7f560c53bb611edb93be))
* Require `internal/container` instead of bundling it ([#325](https://github.com/php-testo/testo/issues/325)) ([f041ebc](https://github.com/php-testo/testo/commit/f041ebcd7fe35deef8c2627da2362e129d154fab))

## [0.10.45](https://github.com/php-testo/testo/compare/0.10.44...0.10.45) (2026-08-29)


### Bug Fixes

* `--log-html` without param reports to the default path ([#311](https://github.com/php-testo/testo/issues/311)) ([4275e2c](https://github.com/php-testo/testo/commit/4275e2c90fdc9c9dba98e996be8eb18ad95fa343))


### Documentation

* **skills:** fix API claims that drifted from the code ([54d69bf](https://github.com/php-testo/testo/commit/54d69bf6837ae51be04e8ebfb1fea0568f571663))

## [0.10.44](https://github.com/php-testo/testo/compare/0.10.43...0.10.44) (2026-08-27)


### Features

* **bench:** add benchmark for arbitrary-precision decimal arithmetic ([b036888](https://github.com/php-testo/testo/commit/b036888fbd15c9bb9a5f14e078cc210d1ef83aba))


### Bug Fixes

* **bench:** partition the variance bands cleanly at frstdev == 10.0 ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))
* **rector:** resolve rule instances via findByContract, require rector/rector ^2.6.4 (Rector 2.6.4 dropped RectorConfig::tagged(); rectorphp/rector[#9870](https://github.com/php-testo/testo/issues/9870)) ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))
* **rector:** surface a rule setup failure as an errored data set ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))


### Code Refactoring

* **codecov:** null-coalescing assignment in CoberturaReport ([e0ff9ac](https://github.com/php-testo/testo/commit/e0ff9ac7e21d419d0985c642972331cf4852d6f3))

## [0.10.43](https://github.com/php-testo/testo/compare/0.10.42...0.10.43) (2026-08-25)


### Features

* **bench:** fail a benchmark when `current` is not the fastest ([0f032fd](https://github.com/php-testo/testo/commit/0f032fd1c8ad5c57714a0ea6d878b332776cf7ee)), closes [#303](https://github.com/php-testo/testo/issues/303)
* **output:** report benchmark measurements in JSON, JUnit and TeamCity ([cfdc27f](https://github.com/php-testo/testo/commit/cfdc27f36be61967acb17ba74bb190d79c7a21e0))


### Bug Fixes

* **bench:** guard the mean percentage against a zero baseline mean ([82d767f](https://github.com/php-testo/testo/commit/82d767fbc2451f62ec0758dd8e46ecc580150c68)), closes [#303](https://github.com/php-testo/testo/issues/303)
* **output:** honour `--no-ansi` and `NO_COLOR` ([#299](https://github.com/php-testo/testo/issues/299)) ([9da803d](https://github.com/php-testo/testo/commit/9da803d40c3bca3f9612d72f23b7596854946dc1))


### Documentation

* **bench:** distinguish the 2% reader bar from the diagnostic threshold ([087faf5](https://github.com/php-testo/testo/commit/087faf587d89ec66ab6920d0a721bff3b3e9f978)), closes [#303](https://github.com/php-testo/testo/issues/303)
* **bench:** drop the false "no bench in a test method" pitfall ([e070a8f](https://github.com/php-testo/testo/commit/e070a8fba1cd8761df100accea0b6b09855ae769)), closes [#303](https://github.com/php-testo/testo/issues/303)
* expand CONTRIBUTING for new contributors ([db6630b](https://github.com/php-testo/testo/commit/db6630ba81053dfb48e655f6a60b22d575202217))
* make AGENTS.md the single source of agent instructions ([db6630b](https://github.com/php-testo/testo/commit/db6630ba81053dfb48e655f6a60b22d575202217))
* **output:** describe the HTML report as opt-in via `--log-html` ([46e794b](https://github.com/php-testo/testo/commit/46e794bd91d2da740e128596734d47bddf7134bb)), closes [#303](https://github.com/php-testo/testo/issues/303)
* **skills:** add `testo-run-tests` skill ([#297](https://github.com/php-testo/testo/issues/297)) ([9513ad1](https://github.com/php-testo/testo/commit/9513ad1ea8826258488b0051c99ac78b263ba366))
* **skills:** merge `testo-fiber` and stale async material into `testo-async` ([fb7ea8f](https://github.com/php-testo/testo/commit/fb7ea8fb0463f06183966c9aa14762d96b150084))
* **skills:** quote frontmatter descriptions containing PHP attributes ([fb7ea8f](https://github.com/php-testo/testo/commit/fb7ea8fb0463f06183966c9aa14762d96b150084))
* **skills:** show a Messenger channel as the PSR-3 logger in the database-plugin example ([83906ee](https://github.com/php-testo/testo/commit/83906ee153f70aa1fce0be41fd7ec78c8f0040be))
* **spec:** add commit-creation spec ([db6630b](https://github.com/php-testo/testo/commit/db6630ba81053dfb48e655f6a60b22d575202217))

## [0.10.42](https://github.com/php-testo/testo/compare/0.10.41...0.10.42) (2026-08-18)


### Features

* **assert:** implement numeric(), notBlank() and sameElementsAs() ([5cc3e53](https://github.com/php-testo/testo/commit/5cc3e5392c0e08beb67df068e8f5e89aba25d282))
* **rector:** convert new assertions and add Repeat/Retry ([5cc3e53](https://github.com/php-testo/testo/commit/5cc3e5392c0e08beb67df068e8f5e89aba25d282))


### Bug Fixes

* **test:** make the PHPUnit mutation mirror run green under PHPUnit 13.3 ([5cc3e53](https://github.com/php-testo/testo/commit/5cc3e5392c0e08beb67df068e8f5e89aba25d282))


### Documentation

* FEATURE_PARITY.md, both TODO.md, and the testo-write-tests / testo-migrate-from-phpunit skills. ([5cc3e53](https://github.com/php-testo/testo/commit/5cc3e5392c0e08beb67df068e8f5e89aba25d282))

## [0.10.41](https://github.com/php-testo/testo/compare/0.10.40...0.10.41) (2026-08-17)


### Features

* **codecov:** add --coverage-level=line|branch|path ([addbb76](https://github.com/php-testo/testo/commit/addbb76016ac5fc0b8d5473084887ab5182a967c))
* **core:** describe a run's time with a `RunTiming` DTO instead of a bare duration ([75c2472](https://github.com/php-testo/testo/commit/75c2472c740e51c416f7d875a4d552276b828541))
* **report:** add a self-contained HTML report ([#291](https://github.com/php-testo/testo/issues/291)) ([d850a8c](https://github.com/php-testo/testo/commit/d850a8c71352312053ee4e27b4eaab0d5b5f2e88))
* **report:** introduce `ReportEvent` and related classes for report generation events ([83deaba](https://github.com/php-testo/testo/commit/83deabaa27d226de5ec326228489f2d0879532b2))


### Bug Fixes

* **codecov:** keep the configured level when CLI report flags activate coverage ([addbb76](https://github.com/php-testo/testo/commit/addbb76016ac5fc0b8d5473084887ab5182a967c))
* **data:** correctly bind non-static DataProvider methods to their instance ([#289](https://github.com/php-testo/testo/issues/289)) ([bab863d](https://github.com/php-testo/testo/commit/bab863d436f01fe3077b47194265408ea33e2aa3))


### Documentation

* **report:** add HTML report spec and document report format ids ([4757b36](https://github.com/php-testo/testo/commit/4757b3617584d7b63c861811a612954048dace08))

## [0.10.40](https://github.com/php-testo/testo/compare/0.10.39...0.10.40) (2026-08-10)


### Features

* **bridge-vcr:** add PHP-VCR bridge ([#267](https://github.com/php-testo/testo/issues/267)) ([32ebe04](https://github.com/php-testo/testo/commit/32ebe048520b0126b130af06ac19465452d92681))
* **fiber:** coroutine scope — Coroutine::spawn()/await()/concurrently() ([#277](https://github.com/php-testo/testo/issues/277)) ([4d7b7ea](https://github.com/php-testo/testo/commit/4d7b7ea48d95af6fdf23f5fd13c6c81849ec7572))
* **pipeline:** make #[FallbackInterceptor] repeatable ([4d7b7ea](https://github.com/php-testo/testo/commit/4d7b7ea48d95af6fdf23f5fd13c6c81849ec7572))
* **release-please:** set initial version to 0.1.0 in configuration ([c7ed053](https://github.com/php-testo/testo/commit/c7ed05343c9f2bf0bf5d35556ab9cfaf580fce8c))
* **teamcity:** report the exact status, assertion count, suite taxonomy and test count ([#278](https://github.com/php-testo/testo/issues/278)) ([d312824](https://github.com/php-testo/testo/commit/d312824ce0768361a707df63cc68d2e3afc9037a))

## [0.10.39](https://github.com/php-testo/testo/compare/0.10.38...0.10.39) (2026-08-06)


### Features

* **bridge-revolt:** add bridge for async tests using Revolt loop ([#269](https://github.com/php-testo/testo/issues/269)) ([b109c63](https://github.com/php-testo/testo/commit/b109c6322b4f0cc99bf375cd77db7434e47890fc))
* **core:** Add `Identity` to test context ([#271](https://github.com/php-testo/testo/issues/271)) ([f17f4ed](https://github.com/php-testo/testo/commit/f17f4ed347986f4ea857f5def3c7425bb02683db))
* **fiber:** new testo/fiber plugin — #[RunInFiber] cooperative-fiber tests ([#268](https://github.com/php-testo/testo/issues/268)) ([a109282](https://github.com/php-testo/testo/commit/a109282c0fbd50374826bdec60715db507e637c9))
* new internal/fiber package with the `FiberLocal` WeakMap primitive (draft) ([b109c63](https://github.com/php-testo/testo/commit/b109c6322b4f0cc99bf375cd77db7434e47890fc))
* **runner:** drive a test case's batch via an optional runner on CaseInfo ([17cf2b8](https://github.com/php-testo/testo/commit/17cf2b8647d70c069f7fea2329a21183b65c433a))


### Bug Fixes

* **codecov:** make per-test coverage fiber-aware ([#276](https://github.com/php-testo/testo/issues/276)) ([8d6f46d](https://github.com/php-testo/testo/commit/8d6f46d640c9befbda619831e35f14557c7eade8))
* **ObjectContainer:** pass current instance to fiber scope callback ([5358b3a](https://github.com/php-testo/testo/commit/5358b3a8fb9a62f743c64784b022c8cd154d447a))
* **plugin-fiber:** move the method-level fiber outside the per-test pipeline so the scoped-state guards run inside it ([b109c63](https://github.com/php-testo/testo/commit/b109c6322b4f0cc99bf375cd77db7434e47890fc))
* **release-please:** keep path-repo dev-aliases in sync with released versions ([24fa0c4](https://github.com/php-testo/testo/commit/24fa0c4c4d0186aafd2c063dcb92a67a6f502029))


### Documentation

* add contributing guide ([a5f11e7](https://github.com/php-testo/testo/commit/a5f11e7fc86b4268bd23edb7c3774be000a7b9ee))


### Code Refactoring

* **assert:** read the assertion state in `AssertJson` through `StaticState::current()` ([b109c63](https://github.com/php-testo/testo/commit/b109c6322b4f0cc99bf375cd77db7434e47890fc))

## [0.10.38](https://github.com/php-testo/testo/compare/0.10.37...0.10.38) (2026-07-03)


### Features

* **bridge-rector:** add TestoRectorSetList for typed set references ([8b48967](https://github.com/php-testo/testo/commit/8b48967076cdc617992bb0c417adcddc0a2d84dc))

## [0.10.37](https://github.com/php-testo/testo/compare/0.10.36...0.10.37) (2026-07-03)


### Bug Fixes

* **runner:** fail the run when a test is aborted by a pipeline error ([#257](https://github.com/php-testo/testo/issues/257)) ([719e10a](https://github.com/php-testo/testo/commit/719e10ab832b6adde5eae249120ab867b5a5e1b7))
* **terminal:** write the stderr channel to the real STDERR stream ([1519834](https://github.com/php-testo/testo/commit/151983433aeae40fb2fdafe50012595b1330a336))


### Documentation

* **skills:** update mocking guidance and bridge integration for Testo ([6163ecd](https://github.com/php-testo/testo/commit/6163ecdd23e96ac53c8659f1f0f0963aaedf10e4))

## [0.10.36](https://github.com/php-testo/testo/compare/0.10.35...0.10.36) (2026-07-03)


### Features

* **bridge-mockery:** add Mockery bridge (testo/bridge-mockery) ([#254](https://github.com/php-testo/testo/issues/254)) ([6f4596e](https://github.com/php-testo/testo/commit/6f4596ebe3120decfbb1e851e78ea06480917fde))
* **core:** fail an empty run instead of reporting success ([18d801d](https://github.com/php-testo/testo/commit/18d801dff7a96ba07fab282a483e4bfc8129eec6))
* **terminal:** show a data provider's description once at the batch node ([#255](https://github.com/php-testo/testo/issues/255)) ([2274e6a](https://github.com/php-testo/testo/commit/2274e6a5c1026f3164a7c101386a64806194203c))
* **terminal:** surface a single test's full channel output ([c75b9a5](https://github.com/php-testo/testo/commit/c75b9a5d41e2f353b461520455883c951ffd512b))

## [0.10.35](https://github.com/php-testo/testo/compare/0.10.34...0.10.35) (2026-07-01)


### Features

* **bridge-rector:** merge adjacent same-head Assert chains (PHPUnit -&gt; Testo) ([c534e4e](https://github.com/php-testo/testo/commit/c534e4ee62327c685bc471af1b0ed775044c84cb))

## [0.10.34](https://github.com/php-testo/testo/compare/0.10.33...0.10.34) (2026-07-01)


### Features

* add Rector bridge for Testo/PHPUnit/Pest test conversion ([#248](https://github.com/php-testo/testo/issues/248)) ([a1953b7](https://github.com/php-testo/testo/commit/a1953b7484d507e3697fef78e14c3adb6475041b))
* **lifecycle:** support lifecycle hooks on top-level functions ([da29d6a](https://github.com/php-testo/testo/commit/da29d6a5af6bcbca28762b29a1744675b88345fc))
* mutation-test core/ with PHPUnit via a Rector-converted mirror ([#250](https://github.com/php-testo/testo/issues/250)) ([523eae7](https://github.com/php-testo/testo/commit/523eae740fb11046eed18f371b7189e469bb9188))


### Bug Fixes

* **skill:** fix description format for coverage skill ([1f5659f](https://github.com/php-testo/testo/commit/1f5659f2824b884e42e054584f8b1fc11b0968d9))


### Code Refactoring

* **assert:** disallow ExpectNoAssertions on a class ([3e156d7](https://github.com/php-testo/testo/commit/3e156d7025008ce33468f01ef2a1753abae18f6c))
* **bridge-rector:** Log fixtures into messenger in testing tool ([523eae7](https://github.com/php-testo/testo/commit/523eae740fb11046eed18f371b7189e469bb9188))
* **rector:** Log fixtures into messenger in testing tool ([8610abb](https://github.com/php-testo/testo/commit/8610abb03b9c54d7aa8b0c1fe0433481f9e412af))

## [0.10.33](https://github.com/php-testo/testo/compare/0.10.32...0.10.33) (2026-06-29)


### Features

* **filter:** support test-type exclusion in `--type` ([#246](https://github.com/php-testo/testo/issues/246)) ([99b0c1e](https://github.com/php-testo/testo/commit/99b0c1e66c286be27bba870e3479e27eaa989626))


### Bug Fixes

* **filter:** declare test type on the #[Test] locator ([99b0c1e](https://github.com/php-testo/testo/commit/99b0c1e66c286be27bba870e3479e27eaa989626))
* **infection:** never run benches under mutation testing ([99b0c1e](https://github.com/php-testo/testo/commit/99b0c1e66c286be27bba870e3479e27eaa989626))


### Documentation

* **skills:** document --type exclusion ([99b0c1e](https://github.com/php-testo/testo/commit/99b0c1e66c286be27bba870e3479e27eaa989626))

## [0.10.32](https://github.com/php-testo/testo/compare/0.10.31...0.10.32) (2026-06-29)


### Bug Fixes

* **pipeline:** correct ConflictPolicy::Error guard and runTestCase pipeline method ([b3da2f0](https://github.com/php-testo/testo/commit/b3da2f08a56eb6698ac63e55db811331bdeac80d))


### Performance Improvements

* **output:** Myers O(ND) line diff behind a Differ abstraction ([#244](https://github.com/php-testo/testo/issues/244)) ([bba9942](https://github.com/php-testo/testo/commit/bba9942ca48ce1af902400642b2f4613b9540f35))


### Code Refactoring

* **infection:** improve test pass determination using JSON output ([f72f291](https://github.com/php-testo/testo/commit/f72f291f2c24a7983fec315a239c27ad93b46f77))

## [0.10.31](https://github.com/php-testo/testo/compare/0.10.30...0.10.31) (2026-06-28)


### Documentation

* Sort Vibe Index badge in README ([a448db1](https://github.com/php-testo/testo/commit/a448db189db67fb8c5f4386a60226296ce94bb1a))

## [0.10.30](https://github.com/php-testo/testo/compare/0.10.29...0.10.30) (2026-06-28)


### Documentation

* Add `Vibe Index` badge ([6b10ec3](https://github.com/php-testo/testo/commit/6b10ec365defe6cb24cb34f72307d174213f09d5))

## [0.10.29](https://github.com/php-testo/testo/compare/0.10.28...0.10.29) (2026-06-26)


### Features

* **assert:** Expose `#[ExpectNoAssertions]` attribute ([#116](https://github.com/php-testo/testo/issues/116)) ([d72d2ea](https://github.com/php-testo/testo/commit/d72d2ea5505199b8bb0d7e69c7a38ef97ed7dd13))

## [0.10.28](https://github.com/php-testo/testo/compare/0.10.27...0.10.28) (2026-06-24)


### Documentation

* Add `testo-increase-coverage` skill ([9634fab](https://github.com/php-testo/testo/commit/9634fab9ab36c11d11ea61b3a83381d2fa493c53))

## [0.10.27](https://github.com/php-testo/testo/compare/0.10.26...0.10.27) (2026-06-24)


### Features

* add sorting functionality for cases and tests using user-defined comparators ([6c95720](https://github.com/php-testo/testo/commit/6c957200a8df317e3c5b1af1e7bfb52167101969))


### Bug Fixes

* **filter:** match inherited tests when filtering by name ([e7c33f5](https://github.com/php-testo/testo/commit/e7c33f559585a7f073f662f686ae2c2e3bde5223))
* **teamcity:** attribute inherited tests to the concrete class ([b03557e](https://github.com/php-testo/testo/commit/b03557efef92c74c3a892c25cb4166958b553b82))
* **teamcity:** render previous throwable message in failure details ([e8688b3](https://github.com/php-testo/testo/commit/e8688b33e6c9e1953d9d8652879604b2091342dd))

## [0.10.26](https://github.com/php-testo/testo/compare/0.10.25...0.10.26) (2026-06-21)


### Bug Fixes

* **junit:** attribute inherited tests to the concrete class ([#231](https://github.com/php-testo/testo/issues/231)) ([fe81392](https://github.com/php-testo/testo/commit/fe8139215b98d018dfc3608af01867a8d6c79df5))

## [0.10.25](https://github.com/php-testo/testo/compare/0.10.24...0.10.25) (2026-06-20)


### Bug Fixes

* **tokenizer:** stop misregistering closures and anonymous-class methods ([d7f8ad9](https://github.com/php-testo/testo/commit/d7f8ad9a8bddeeb039753a785fd3b50eca1adff4))


### Performance Improvements

* **tokenizer:** tokenize with PhpToken instead of token_get_all ([#230](https://github.com/php-testo/testo/issues/230)) ([a2262ad](https://github.com/php-testo/testo/commit/a2262ad61c27e4d1bb985748be187c965a2baeae))

## [0.10.24](https://github.com/php-testo/testo/compare/0.10.23...0.10.24) (2026-06-19)


### Features

* **assert:** add `notContains` assertion to iterable type ([c320fbf](https://github.com/php-testo/testo/commit/c320fbf1501911dcc0c079a68039531a730eee99))
* **filter:** filtering with `#[Group]` attr and `--group` flag ([#227](https://github.com/php-testo/testo/issues/227)) ([624b9ab](https://github.com/php-testo/testo/commit/624b9ab877b5d4e0c24c2e594ac4da1890182df1))
* **filter:** support CLI options/arguments/env in `TestingSuite` ([624b9ab](https://github.com/php-testo/testo/commit/624b9ab877b5d4e0c24c2e594ac4da1890182df1))
* **output:** add JSON output plugin with `--json` and `--log-json` flags ([#228](https://github.com/php-testo/testo/issues/228)) ([abb91b3](https://github.com/php-testo/testo/commit/abb91b37a41ec1c10a28a8c0802a1c55411956a4))
* **teamcity:** emit test description as TeamCity metainfo on testStarted ([75fee02](https://github.com/php-testo/testo/commit/75fee0229a1e76912ab19c3a90de5a499aa41e8b))


### Documentation

* **skills:** add `testo-mutation-testing` skill ([273ad95](https://github.com/php-testo/testo/commit/273ad95cbcad40a1221b707983488e464aaeb22b))
* **skills:** clarify Group attribute namespace in migrate-from-phpunit skill ([02401cf](https://github.com/php-testo/testo/commit/02401cfc7e66e25c8e69dd4fbbcce80a773c8244))


### Code Refactoring

* **output:** coalesce consecutive same-channel output in JSON report ([bec606b](https://github.com/php-testo/testo/commit/bec606b9dec8ac3fd045704569a115b9d71f89d9))

## [0.10.23](https://github.com/php-testo/testo/compare/0.10.22...0.10.23) (2026-06-11)


### Bug Fixes

* add `psr/log` dependency for messenger ([d02ec96](https://github.com/php-testo/testo/commit/d02ec96d2dc6971b8ce6e841cc4f8ffd44ec8f5d))

## [0.10.22](https://github.com/php-testo/testo/compare/0.10.21...0.10.22) (2026-06-10)


### Features

* Add Facade package ([50fe007](https://github.com/php-testo/testo/commit/50fe0070205b3f676f645e58e35df7d86e15b689))

## [0.10.21](https://github.com/php-testo/testo/compare/0.10.20...0.10.21) (2026-06-09)


### Bug Fixes

* **codecov:** detect Xdebug coverage mode via xdebug_info('mode') ([703f9ca](https://github.com/php-testo/testo/commit/703f9ca54d29d15add1a32733a4964f81e4d3f89))

## [0.10.20](https://github.com/php-testo/testo/compare/0.10.19...0.10.20) (2026-06-07)


### Bug Fixes

* **codecov:** enforce --coverage driver requirement during configuration ([1e143d3](https://github.com/php-testo/testo/commit/1e143d309b1cd24b2fccf6c0db39c03c1b30e0a1))

## [0.10.19](https://github.com/php-testo/testo/compare/0.10.18...0.10.19) (2026-06-07)


### Code Refactoring

* **messenger:** Move messenger into Core ([0ac2728](https://github.com/php-testo/testo/commit/0ac272898b9e24e240f1e301573c8102abbc2ce0))

## [0.10.18](https://github.com/php-testo/testo/compare/0.10.17...0.10.18) (2026-06-06)


### Bug Fixes

* **release:** pin testo/testo with open upper bound to resolve on dev branches ([c9b4762](https://github.com/php-testo/testo/commit/c9b4762bb9331e022f6428c73a715f17cbc36cf8))


### Code Refactoring

* **core:** Change DTO classes to readonly ([1f3e49b](https://github.com/php-testo/testo/commit/1f3e49bba85a3a7b87d6c91bebc3c338276d4298))

## [0.10.17](https://github.com/php-testo/testo/compare/0.10.16...0.10.17) (2026-06-06)


### Features

* **core:** aggregate run statistics via Summary DTO and show assertions ([cd20c42](https://github.com/php-testo/testo/commit/cd20c42e034376721c820dc34d628ba5c1598f63))
* **coverage:** add CLI flags for Clover, Cobertura, and XML coverage reports ([#204](https://github.com/php-testo/testo/issues/204)) ([f87365b](https://github.com/php-testo/testo/commit/f87365bacb1e1dab1f909258b698b28236f48bb1))
* **testing:** implement property autowiring with `Inject` attribute and `InjectPlugin` ([0915a3f](https://github.com/php-testo/testo/commit/0915a3f0d6969b4b477278e023c6e4d5f44ae63b))


### Bug Fixes

* **repeat:** ensure log messages end with a newline for clarity ([a549ce7](https://github.com/php-testo/testo/commit/a549ce7a68cacace7a507f599cb5cc0e34d7e014))


### Code Refactoring

* **teamcity:** Disable rendering if channel title ([d12228f](https://github.com/php-testo/testo/commit/d12228fdd4bc3ca1604016aad1de9a561315072c))
* **testing:** update TestRunner namespace from Traits to Helper ([14ebce3](https://github.com/php-testo/testo/commit/14ebce3a0191f82e8dbf5ae145dd3c435ef64fd0))

## [0.10.16](https://github.com/php-testo/testo/compare/0.10.15...0.10.16) (2026-06-02)


### Features

* **messenger:** implement fork functionality for mergeable child branches ([341f38a](https://github.com/php-testo/testo/commit/341f38a2e91d86121640842497ca5f749c12fade))
* **repeat:** integrate Messenger into RepeatInterceptor ([fe12ad5](https://github.com/php-testo/testo/commit/fe12ad5b038351d5b4f35de286795caffc2a1b59))
* **retry:** integrate Messenger for logging in right way ([cb7786f](https://github.com/php-testo/testo/commit/cb7786fac73378864a7b36a2da9430d6f8e75392))


### Bug Fixes

* **messenger:** correct package name from 'destroyable' to 'destroy' ([b11b6ee](https://github.com/php-testo/testo/commit/b11b6eebd38fe247c74b09367633efb0ccd202d4))


### Code Refactoring

* **assert:** Migrate Assert plugin to channels ([9a13ff1](https://github.com/php-testo/testo/commit/9a13ff17efea95b4ab8289dea8913b3ec4f96a30))
* **bench:** Send benchmark results into messenger ([e7fa77a](https://github.com/php-testo/testo/commit/e7fa77a8d9a3ae49ab27ddf05a9cbd0d082b389c))
* **messenger:** adjust ORDER constant for output capturing scope ([ea8b1f5](https://github.com/php-testo/testo/commit/ea8b1f52c907cff5b05635f89aef5ed49dee9366))
* **retry:** Disable Messenger forks for this plugin ([e0fbc32](https://github.com/php-testo/testo/commit/e0fbc3264b72529cd6c040e17b75383b8713d900))

## [0.10.15](https://github.com/php-testo/testo/compare/0.10.14...0.10.15) (2026-06-01)


### Features

* **core:** add `Message` DTOs to store test messages ([36e3e32](https://github.com/php-testo/testo/commit/36e3e323d8a338f3c6a1ac987d46514de72a7263))
* introduce Verbosity enum to manage console output levels ([f0359d7](https://github.com/php-testo/testo/commit/f0359d7f6063154042591437e539e160ef7be460))
* **messenger:** Add Messenger plugin ([3e50a92](https://github.com/php-testo/testo/commit/3e50a92a29a3803b7bd09fe97bb9aa922d40a84b))
* **teamcity:** Support real-time message streaming with channel attributes ([39ed14b](https://github.com/php-testo/testo/commit/39ed14baf3de0dde4cc7677d74515ac6dfcae467))
* **terminal:** Support messages stream rendering with verbosity ([b4175e8](https://github.com/php-testo/testo/commit/b4175e8d1727fe7902a012292ff522e16cbd6269))
* **testing:** add support for extra plugins in TestingSuite configuration ([d2eae1c](https://github.com/php-testo/testo/commit/d2eae1c07140763cc9db584cc8b2a0dbf73ff7dc))


### Bug Fixes

* **codecov:** collect per-data-set coverage from MultipleResult child results ([b287f91](https://github.com/php-testo/testo/commit/b287f91d6e8e019a7e8566c6905c20dad0393c23))
* **data:** accumulate data sets across all provider attributes instead of keeping only the last ([b287f91](https://github.com/php-testo/testo/commit/b287f91d6e8e019a7e8566c6905c20dad0393c23))

## [0.10.14](https://github.com/php-testo/testo/compare/0.10.13...0.10.14) (2026-05-27)


### Code Refactoring

* Improve summary format in CLI ([e7f5948](https://github.com/php-testo/testo/commit/e7f59480b4bdc2d65d06f99bbeef15dc19a91ff3))

## [0.10.13](https://github.com/php-testo/testo/compare/0.10.12...0.10.13) (2026-05-27)


### Features

* Add domain exceptions to skip or cancel test ([#191](https://github.com/php-testo/testo/issues/191)) ([6d800e0](https://github.com/php-testo/testo/commit/6d800e04d9c7185c7b48c51c9efce743492b9042))
* **assert:** Expose `Assert::notNull()` ([#189](https://github.com/php-testo/testo/issues/189)) ([6523c6a](https://github.com/php-testo/testo/commit/6523c6ad8b9c9bf3c40d721b4347488f14809bc3))


### Documentation

* Update README to enhance `init` command setup instructions ([f7a8391](https://github.com/php-testo/testo/commit/f7a83916257af9d1cd0670f723301d347297e35a))
* Update README with additional test execution instructions ([6ef9556](https://github.com/php-testo/testo/commit/6ef95564e8afe1d56714f827c35acfd86ef15d5f))

## [0.10.12](https://github.com/php-testo/testo/compare/0.10.11...0.10.12) (2026-05-20)


### Features

* Add `init` command ([#182](https://github.com/php-testo/testo/issues/182)) ([cd940d6](https://github.com/php-testo/testo/commit/cd940d6013d6e2942e8ae2e766d23f7d398313af))


### Bug Fixes

* **symfony-console:** Make init test compatible with Symfony 8 (no `add()`) ([42888e8](https://github.com/php-testo/testo/commit/42888e8be7cc518372ad58bbdcbe3c978e253cd9))
* **symfony-console:** Make init treat --path as the project root ([0f5de95](https://github.com/php-testo/testo/commit/0f5de956cdfd16505060742ee02c6af1f6927606))

## [0.10.11](https://github.com/php-testo/testo/compare/0.10.10...0.10.11) (2026-05-18)


### Bug Fixes

* Allow `infection/include-interceptor` v1 ([#184](https://github.com/php-testo/testo/issues/184)) ([cc7018c](https://github.com/php-testo/testo/commit/cc7018cf5e997b7be9d34e544d581d2deb6781ba))
* **assert:** Add missing psalm/phpstan assert annotations ([#179](https://github.com/php-testo/testo/issues/179)) ([0af9eb0](https://github.com/php-testo/testo/commit/0af9eb082c5a54f79657ff47cfca47ffeef6f0c3))


### Documentation

* Align Test/Test Case/Test Suite terminology across docs, events, and skills ([fa56ade](https://github.com/php-testo/testo/commit/fa56adef60dae79e613e60774ec871c184434a1f))

## [0.10.10](https://github.com/php-testo/testo/compare/0.10.9...0.10.10) (2026-05-14)


### Bug Fixes

* **coverage:** Check for Xdebug coverage mode before initializing driver ([5254038](https://github.com/php-testo/testo/commit/52540384e80dde58697007c4ee42925f72b70b7b))
* **lifecycle:** Remove lifecycle methods from test collection ([268e635](https://github.com/php-testo/testo/commit/268e6352e859ce5b8c3d208dd4b5a2cc8d318da2))


### Documentation

* Add AI Agent skills ([0315d1c](https://github.com/php-testo/testo/commit/0315d1c7fa52df012f50bfe8b0fe7e4ef0587bb9))

## [0.10.9](https://github.com/php-testo/testo/compare/0.10.8...0.10.9) (2026-05-12)


### Features

* **core:** Add ability to remove a test from a test set on locating ([77e50eb](https://github.com/php-testo/testo/commit/77e50eb39a6cd725ff9f9f0532e9767067036dfe))
* **repeat:** Add `maxFailures` option ([#114](https://github.com/php-testo/testo/issues/114)) ([b250922](https://github.com/php-testo/testo/commit/b250922567a47337ce47f4e6f7431b95d56c9179))


### Documentation

* Add AGENTS.md for AI coding agents and update CLAUDE.md links ([849e035](https://github.com/php-testo/testo/commit/849e03500582940c44409162251d61861cfc2b33))
* **repeat:** Clarify documentation for Repeat class and parameters ([2544390](https://github.com/php-testo/testo/commit/25443909fb6f309b61d921796b63d51585d35908))

## [0.10.8](https://github.com/php-testo/testo/compare/0.10.7...0.10.8) (2026-05-10)


### Features

* **assert:** Add `ComparisonFailure` ([46c7045](https://github.com/php-testo/testo/commit/46c704591af17a66f25c4b4e674b6d9c51b5db9a))
* **assert:** Add DIFF into output ([bf41558](https://github.com/php-testo/testo/commit/bf415588296700bbcb56ce08d59b9f1fcd0f9ea6))


### Bug Fixes

* **core:** Repair filtering by multiple files in the same directory ([861923c](https://github.com/php-testo/testo/commit/861923c4bb9965e24723e6487a3d2da538a42571))
* **infection:** enable IncludeInterceptor before requiring composer autoload ([0240517](https://github.com/php-testo/testo/commit/0240517bae0f6178b71f4fc4325c9baa0ace2446))
* **infection:** pass Testo's `--path` values relative to `projectDir` ([c624250](https://github.com/php-testo/testo/commit/c62425072ddd19c134268f490fbf64973481e291))


### Code Refactoring

* **assert:** Remove `AssertException` and use `AssertionException` instead ([b4166f6](https://github.com/php-testo/testo/commit/b4166f65b1832156dbad289525750b2729f11354))

## [0.10.7](https://github.com/php-testo/testo/compare/0.10.6...0.10.7) (2026-05-08)


### Features

* **test:** allow #[Test] attribute on private methods ([86a1dfd](https://github.com/php-testo/testo/commit/86a1dfdbb33e41926ded9f9052139265ca440046))


### Code Refactoring

* **core:** Remove block-annotations from tests description ([c6a1e20](https://github.com/php-testo/testo/commit/c6a1e20ed79489acd0a14e962de52de320a931f0))

## [0.10.6](https://github.com/php-testo/testo/compare/0.10.5...0.10.6) (2026-05-07)


### Features

* **output:** Add `testo:data-*` attributes into JUnit format ([ccb19ed](https://github.com/php-testo/testo/commit/ccb19ed566ecb977dca276394888207a317df95d))
* **output:** Add test type filter to JUnit plugin ([954b3c4](https://github.com/php-testo/testo/commit/954b3c402af77a74881391e48f58260a7887f196))


### Bug Fixes

* **inline:** Repair running of inline tests on a user function ([3866d6d](https://github.com/php-testo/testo/commit/3866d6dc56fb8e8916e37c51cb3e81949805e2cc))
* **output:** Wrap every test function with individual testsuite tag with its namespace in JUnit report ([ccb19ed](https://github.com/php-testo/testo/commit/ccb19ed566ecb977dca276394888207a317df95d))


### Code Refactoring

* **codecov:** Enable covering Inline tests by default again ([4b9bc47](https://github.com/php-testo/testo/commit/4b9bc47491a6b448ae6042986a615f46429f035c))
* **codecov:** Stop covering Inline tests by default because of [#159](https://github.com/php-testo/testo/issues/159) ([94ac94c](https://github.com/php-testo/testo/commit/94ac94c5ce146b08cc1f461e5bb907addb17d620))

## [0.10.5](https://github.com/php-testo/testo/compare/0.10.4...0.10.5) (2026-05-05)


### Features

* Add JUnit output format with CLI flag `--log-junit` ([#122](https://github.com/php-testo/testo/issues/122)) ([c138d1d](https://github.com/php-testo/testo/commit/c138d1dc1481bca85f0851c7ca3e25427a3cecda))
* **infection:** Use JUnit format with fallback to reflection ([248d811](https://github.com/php-testo/testo/commit/248d811345df0dc462f98a5ac5fc5d8ebe98265c))

## [0.10.4](https://github.com/php-testo/testo/compare/0.10.3...0.10.4) (2026-05-02)


### Bug Fixes

* **composer:** Switch testo/* requires from `^1.0@dev` to `0.1 - 1` ([403768f](https://github.com/php-testo/testo/commit/403768f9058cf09bca8c823f76e64530e31e1dc4))

## [0.10.3](https://github.com/php-testo/testo/compare/0.10.2...0.10.3) (2026-05-02)


### Features

* Add Infection bridge ([#126](https://github.com/php-testo/testo/issues/126)) ([3229bcc](https://github.com/php-testo/testo/commit/3229bcc529bdde8b582bec54361a1ab44c69220c))
* **Assert:** Add `Expect::exception()` strictness mode ([#118](https://github.com/php-testo/testo/issues/118)) ([ee35079](https://github.com/php-testo/testo/commit/ee35079a24e02fdd15d2235a5396e360a083a06c))
* **Codecov:** Add PHPUnit XML report format ([#124](https://github.com/php-testo/testo/issues/124)) ([604af51](https://github.com/php-testo/testo/commit/604af51245448d567382938b18a2a5b6e1777aa8))


### Bug Fixes

* **Tokenizer:** Fixed methods detecting in the `getMethodsFQN` method ([323d815](https://github.com/php-testo/testo/commit/323d815ee8d0796065e0c61ce71acb890b71d75a))


### Documentation

* **repeat:** Update README with project details and usage instructions ([eac870d](https://github.com/php-testo/testo/commit/eac870df54d381ad181b94af855c56acd4fdc895))
* **spec:** Add guide for creating new plugins ([219ecb6](https://github.com/php-testo/testo/commit/219ecb62931cf49ecf4f0b5eca69867177ebd482))


### Code Refactoring

* **assert:** Move Assert plugin in a separated repository ([12d2796](https://github.com/php-testo/testo/commit/12d27966971e2451286bdd224d0f19d8e6d27b06))
* **bench:** Move Bench plugin in a separated repository ([fd0fd73](https://github.com/php-testo/testo/commit/fd0fd735c164de256289b902e1227d4bcf653036))
* **bridge-symfony-console:** Rename Symfony Console bridge ([0261f06](https://github.com/php-testo/testo/commit/0261f0641e7650cf92f5a3306bc5706bf8dcdf0b))
* **bridge-symfony:** Move Symfony bridge in a separated repository ([0d5d1c9](https://github.com/php-testo/testo/commit/0d5d1c9fe17a93046d77388586f1cf7b1e50da84))
* **codecov:** Move Codecov plugin in a separated repository ([63983b1](https://github.com/php-testo/testo/commit/63983b13b811a50ddbe5dfbbca3630105d75700d))
* **Codecov:** Simplify PhpUnitXmlReport ([180f3cb](https://github.com/php-testo/testo/commit/180f3cbac7082cd991ca8d216554c5d1bc2d3f80))
* **convention:** Move Convention plugin in a separated repository ([1a4044f](https://github.com/php-testo/testo/commit/1a4044f0390d3cd16964f47b069471d7a5c9a3b6))
* **data:** Move Data plugin in a separated repository ([8f3d971](https://github.com/php-testo/testo/commit/8f3d971a331db5e3d6bfb911a5f941e75d498945))
* **filter:** Move Filter plugin in a separated repository ([651a761](https://github.com/php-testo/testo/commit/651a76145a5833716a042dec19cbee2c01c67208))
* **inline:** Move Inline plugin in a separated repository ([4e2342c](https://github.com/php-testo/testo/commit/4e2342c9cefc0b3c92a7570ed02b3369f3ad6206))
* **lifecycle:** Move Lifecycle plugin in a separated repository ([cb0ea16](https://github.com/php-testo/testo/commit/cb0ea1656137d4406ac843c921aa1ff1ad4997a8))
* Move all php files into `core` dir ([743cb4f](https://github.com/php-testo/testo/commit/743cb4f42d7e6a8bcd5c3ca467b03aa8236cd645))
* Normalize branch-aliases ([6fd048c](https://github.com/php-testo/testo/commit/6fd048c31fa46080c68aad61f518fb4bf564e8b9))
* Normalize Test Suite naming ([9fd0cd3](https://github.com/php-testo/testo/commit/9fd0cd33f1ce6e6a49332be53d98bf6f78a15217))
* **output-teamcity:** Move Output/Teamcity back into core ([9558d46](https://github.com/php-testo/testo/commit/9558d466dfdb94ff2f08a48ac16a4706efc2baa2))
* **output-teamcity:** Move Output/Teamcity plugin in a separated repository ([1db6c20](https://github.com/php-testo/testo/commit/1db6c20b63f86f880a98e047ef2340827d059bdc))
* **repeat:** Move Repeat plugin in a separated repository ([a3bf466](https://github.com/php-testo/testo/commit/a3bf466a5ed743e747718f64d95f139557b311f0))
* **retry:** Move Retry plugin in a separated repository ([0fa769e](https://github.com/php-testo/testo/commit/0fa769ec9e570e6ed57f195d15ca9e3db3851e47))
* **test:** Move Test plugin in a separated repository ([21033ca](https://github.com/php-testo/testo/commit/21033cadbbf23f10aa660fc15f00c68b9a67a59c))

## [0.10.2](https://github.com/php-testo/testo/compare/0.10.1...0.10.2) (2026-04-07)


### Features

* **Assert:** Add `::between` assertion method for numeric values ([6b18d6e](https://github.com/php-testo/testo/commit/6b18d6e531f82ea5eb9161ff005b38ac3bee2000))
* **Codecov:** Add `Covers` and `CoversNothing` attributes ([#110](https://github.com/php-testo/testo/issues/110)) ([048ff91](https://github.com/php-testo/testo/commit/048ff9100c91bd23d9e1d65d0426e6846adcd081))
* **Codecov:** Add Codecov plugin ([#109](https://github.com/php-testo/testo/issues/109)) ([add5065](https://github.com/php-testo/testo/commit/add5065588e7737140102ce512734364d8a2d307))
* **Repeat:** Expose `#[Repeat] attribute ([#113](https://github.com/php-testo/testo/issues/113)) ([38e8d29](https://github.com/php-testo/testo/commit/38e8d29105b8ea5e20b485944e9bca8ccc92b1a4))


### Bug Fixes

* **Bench:** Fix running functions ([12daa52](https://github.com/php-testo/testo/commit/12daa52a9b3b44134eef5ec1a859a1e4cf0b0604))
* **Repeat:** Stop repeating on Cancelled/Skipped/Aborted statuses ([2fdce34](https://github.com/php-testo/testo/commit/2fdce34a6f36bb908e51907e65709ca524857e3e))


### Documentation

* **Assert:** Add notes to interfaces indicating they are not for userland implementation ([e13d2c2](https://github.com/php-testo/testo/commit/e13d2c2518aeeec05e1e7f1518ef282b1a215376))


### Code Refactoring

* **Container:** Stop cloning enums; add `destroy` option to `Container::set()` method ([add5065](https://github.com/php-testo/testo/commit/add5065588e7737140102ce512734364d8a2d307))
* **Repeat:** Change Retry/Repeat/Assert interceptors priority; polish the code ([38e8d29](https://github.com/php-testo/testo/commit/38e8d29105b8ea5e20b485944e9bca8ccc92b1a4))

## [0.10.1](https://github.com/php-testo/testo/compare/0.10.0...0.10.1) (2026-03-22)


### Features

* **Assert:** Implement JSON assertion features ([#106](https://github.com/php-testo/testo/issues/106)) ([25bf75c](https://github.com/php-testo/testo/commit/25bf75c7a1c2bdfad49b751be831e45080aa3f18))
* Implement `Expect::exception()` methods ([#104](https://github.com/php-testo/testo/issues/104)) ([8b89874](https://github.com/php-testo/testo/commit/8b8987412dcb87cdaec963c82509b6e58675f1f4))


### Code Refactoring

* **Assert:** Change return type from `self` to `static` in exception handling methods ([6b25254](https://github.com/php-testo/testo/commit/6b25254654841a877a2318955139befcd426e398))

## [0.10.0](https://github.com/php-testo/testo/compare/0.9.0...0.10.0) (2026-03-17)


### ⚠ BREAKING CHANGES

* **Test:** Remove `description` parameter from the `#[Test]` attribute
* **Lifecycle:** Rename attributes to be more clear
* Remove `$parallel` flag from `SuiteConfig`
* Rename `\Testo\Retry\RetryPolicy` to `\Testo\Retry`
* Prepare moving `ObjectContainer` into `internal/container` package
* Change namespaces for many classes
* **Bench:** Move `#[Bench]` into `Testo` namespace
* Change namespaces for `PluginConfigurator`, `Filter`
* **Test:** `#[AssertMethod]` attribute moved to the `Testo\Common\Attribute` namespace
* **Test:** `#[Test]` attribute moved to the `Testo` namespace

### Features

* **Test:** `#[Test]` attribute finder is a plugin now ([7987dc7](https://github.com/php-testo/testo/commit/7987dc7fc09b0d373a940e63603950d6a07e5436))


### Bug Fixes

* Resolve decrement on type `null` ([9c79e00](https://github.com/php-testo/testo/commit/9c79e0038a4c8d0f9b4ac670502789d1863fed5a))
* **Test:** Detect test methods with 'never' return type in annotated class ([e2eafbd](https://github.com/php-testo/testo/commit/e2eafbd1f7702771df05202d56bfc89c8c146756))


### Code Refactoring

* **Bench:** Move `#[Bench]` into `Testo` namespace ([46c46bb](https://github.com/php-testo/testo/commit/46c46bbe8701df5e74d33199a8204f2566679530))
* Change namespaces for `PluginConfigurator`, `Filter` ([53808e8](https://github.com/php-testo/testo/commit/53808e88e06b17654c97d6f1b940331272a51913))
* Change namespaces for many classes ([7a24e94](https://github.com/php-testo/testo/commit/7a24e945292339ef50ae63ca42475c2768ac639b))
* **Filter:** Filter functionality separated to a plugin ([53808e8](https://github.com/php-testo/testo/commit/53808e88e06b17654c97d6f1b940331272a51913))
* **Lifecycle:** Rename attributes to be more clear ([aa314b3](https://github.com/php-testo/testo/commit/aa314b3dc98278547a32837e1d658035b1e587cb))
* Prepare moving `ObjectContainer` into `internal/container` package ([0728069](https://github.com/php-testo/testo/commit/0728069423cf368c5614429c94a4db74468ed9ac))
* Remove `$parallel` flag from `SuiteConfig` ([27fefa8](https://github.com/php-testo/testo/commit/27fefa8ba6d28dda197d16a7b7ef37c7dff4069f))
* Rename `\Testo\Retry\RetryPolicy` to `\Testo\Retry` ([8ad754b](https://github.com/php-testo/testo/commit/8ad754b1c12ec444a9b2eefe357c99b8dc8d44aa))
* **Test:** `#[AssertMethod]` attribute moved to the `Testo\Common\Attribute` namespace ([277d2c4](https://github.com/php-testo/testo/commit/277d2c40b4f473b1e156d859fb789ccb37f624e5))
* **Test:** `#[Test]` attribute moved to the `Testo` namespace ([7987dc7](https://github.com/php-testo/testo/commit/7987dc7fc09b0d373a940e63603950d6a07e5436))
* **Test:** Remove `description` parameter from the `#[Test]` attribute ([4667abd](https://github.com/php-testo/testo/commit/4667abd81b0c4cb94548bc1fc5b29f5108b135db))

## [0.9.0](https://github.com/php-testo/testo/compare/0.8.1...0.9.0) (2026-03-14)


### ⚠ BREAKING CHANGES

* **Assert:** Use ACTUAL, EXPECTED order in assertions

### Features

* **Assert:** Add `Assert::count()` method ([16dfa0f](https://github.com/php-testo/testo/commit/16dfa0fc707fffa106c1887654670e01908d3eda))
* **Assert:** All the assertion and expectation exceptions are extended from `LogicException` now ([#96](https://github.com/php-testo/testo/issues/96)) ([8c1a510](https://github.com/php-testo/testo/commit/8c1a510c19f41722aaa1c19941402b2542125127))
* **Assert:** Assertion feature is a plugin now ([365b52f](https://github.com/php-testo/testo/commit/365b52ff668d72d9fa096ac62f50b0b0c09e55e1))
* **Config:** Support arrays instead of `FinderConfig` in `ApplicationConfig` and `SuiteConfig` ([df26e30](https://github.com/php-testo/testo/commit/df26e30cc1d9866a8afd688d6657aebb3a1bf607))


### Bug Fixes

* **Inline:** Respect filtering DataProvider options ([8656891](https://github.com/php-testo/testo/commit/8656891a73df2f8f52af9d9fdac2ee87ee14a0ae))
* **Teamcity:** Send full DataSet coordinates in FQN ([8656891](https://github.com/php-testo/testo/commit/8656891a73df2f8f52af9d9fdac2ee87ee14a0ae))


### Code Refactoring

* **Assert:** Use ACTUAL, EXPECTED order in assertions ([b606c3d](https://github.com/php-testo/testo/commit/b606c3daaa0ff06273536b37a7878ef6549c7c78))
* **Filter:** Add properties normalization to absolute Path ([e3a2e8e](https://github.com/php-testo/testo/commit/e3a2e8e04ea5b2b5c68188507bea5bbb1591bde9))

## [0.8.1](https://github.com/php-testo/testo/compare/0.8.0...0.8.1) (2026-03-11)


### Features

* **Application:** Add `plugins` into `SuiteConfig` ([82f7d8c](https://github.com/php-testo/testo/commit/82f7d8c5df23f4042725950b7a8f96c945065be2))
* **Bench:** Benchmarking feature is a plugin now ([ea05797](https://github.com/php-testo/testo/commit/ea0579712d6c3587e0452232847eb767b436d283))
* **Config:** Add plugin configuration system with defaults management. ([2380d15](https://github.com/php-testo/testo/commit/2380d15930c8d16fc8dc3df7b097ae1f8c060a5e))
* **Container:** Add `scope()` method ([8e6697a](https://github.com/php-testo/testo/commit/8e6697a2ed5b6b4f305db15f507d4af1375ed6dd))
* **Convention:** Move tests prefix-suffix finder into the new `Convention` plugin ([e09c90c](https://github.com/php-testo/testo/commit/e09c90cc0f3b1e77a5621def064dd515d6737342))
* **Inline:** Inline Tests feature is a plugin now ([09b166b](https://github.com/php-testo/testo/commit/09b166b44f0bd1c6bed07a318a56d319bc954c1d))
* **Lifecycle:** Lifecycle feature is a plugin now ([dd9e483](https://github.com/php-testo/testo/commit/dd9e4839862c9471fa69ba4d5ff85b1043710732))
* **Pipeline:** Make `Interceptor` interface public ([2bebcd8](https://github.com/php-testo/testo/commit/2bebcd896cc5879eb1cc3408061e376ae0027077))


### Code Refactoring

* **Application:** Run each test suite in an isolated container scope ([aa29419](https://github.com/php-testo/testo/commit/aa294190051d8301e246aaafc482fbba731492fc))
* **Core:** Rename Test Invoker into Test Handler ([82f7d8c](https://github.com/php-testo/testo/commit/82f7d8c5df23f4042725950b7a8f96c945065be2))
* **Filter:** Filter by path before scanning FS ([f11130a](https://github.com/php-testo/testo/commit/f11130a21d1b1be3f62112e69d219f5f68bff476))

## [0.8.0](https://github.com/php-testo/testo/compare/0.7.2...0.8.0) (2026-03-07)


### ⚠ BREAKING CHANGES

* Move `#[Test]` attribute into `Testo\Attribute` namespace

### Features

* Add `#[AssertMethod]` attribute ([#99](https://github.com/php-testo/testo/issues/99)) ([5623710](https://github.com/php-testo/testo/commit/562371045b248e81bd0bb03f0269d8c7c48fbe95))


### Code Refactoring

* Move `#[Test]` attribute into `Testo\Attribute` namespace ([5623710](https://github.com/php-testo/testo/commit/562371045b248e81bd0bb03f0269d8c7c48fbe95))
* Move Terminal and Teamcity renderers into Output namespace ([5623710](https://github.com/php-testo/testo/commit/562371045b248e81bd0bb03f0269d8c7c48fbe95))

## [0.7.2](https://github.com/php-testo/testo/compare/0.7.1...0.7.2) (2026-03-05)


### Features

* **Bench:** Add `warmup` and reporting; update statistics and reasoning ([44a9f75](https://github.com/php-testo/testo/commit/44a9f75b8e420689308dc910d92b283e721c88c6))
* **Bench:** Add Attributed benchmarks PoC ([#92](https://github.com/php-testo/testo/issues/92), [#94](https://github.com/php-testo/testo/issues/94)) ([60b5201](https://github.com/php-testo/testo/commit/60b5201770ac902916e63a1f8a43f0e53baa78c7))
* **CLI:** Add filtering by test type (flag `--type`) ([2aa9b05](https://github.com/php-testo/testo/commit/2aa9b05c2428567201cf9699b49cc51903f915aa))
* **Framework:** Add Session and Worker events ([a663b71](https://github.com/php-testo/testo/commit/a663b710a5fb64183c8ef9a6b6925e715300c180))
* **Maintenance:** Bump min PHP version to 8.2 ([7cbf6d3](https://github.com/php-testo/testo/commit/7cbf6d398461dd7b71d951dbe31f9f17cf375286))


### Code Refactoring

* **CLI:** Print environment info ([a663b71](https://github.com/php-testo/testo/commit/a663b710a5fb64183c8ef9a6b6925e715300c180))
* **Core:** Add `testType` filter option into `InterceptorOptions` ([2aa9b05](https://github.com/php-testo/testo/commit/2aa9b05c2428567201cf9699b49cc51903f915aa))
* **Core:** Group tests by types. So, different test types can be used on the same method. ([a65e1cb](https://github.com/php-testo/testo/commit/a65e1cbd9098c629956d5f683aa6c959f6d4367d))
* **Teamcity:** Render environment info ([a663b71](https://github.com/php-testo/testo/commit/a663b710a5fb64183c8ef9a6b6925e715300c180))

## [0.7.1](https://github.com/php-testo/testo/compare/0.7.0...0.7.1) (2026-02-01)


### Features

* **Common:** Add `Reflection::findMethodsWithAttribute()` ([c0dec74](https://github.com/php-testo/testo/commit/c0dec7424799b33ffc665b7c64d3d729c94be613))
* **Data:** `DataZip` now accepts any Data source ([a771833](https://github.com/php-testo/testo/commit/a77183308ff27b7435c3b0f31a67f961b372c133))
* **Data:** Add `DataUnion` attribute ([d8a0400](https://github.com/php-testo/testo/commit/d8a040037ecc2d2be654eb24e35e09dd003effb0))
* **Data:** Add `DataZip` and `DataCross` attributes ([#93](https://github.com/php-testo/testo/issues/93)) ([5b42e7c](https://github.com/php-testo/testo/commit/5b42e7c0e0e786f3ae5982ab0ce85a610ddff65b))
* **Data:** New behavior for `DataZip`: if the providers have different lengths, the resulting data sets will be as many as the shortest provider. ([d2d13b7](https://github.com/php-testo/testo/commit/d2d13b70d605ceb60809fe6c8bbf6207c817ef8d))
* **Lifecycle:** Add `Before*` and `After*` attributes ([#90](https://github.com/php-testo/testo/issues/90)) ([f60c9bf](https://github.com/php-testo/testo/commit/f60c9bf5aaeb584b5b8f2ad21831c2cb24042e2c))
* **Locators:** Enhance tests detection by name convention, support functions. ([83fdc27](https://github.com/php-testo/testo/commit/83fdc2760e67ef8c8a953656e68f00ddeff78292))
* **Reflection:** Add method `getAttributesFromCallStack()` to retrieve attributes from the call stack ([2c0f790](https://github.com/php-testo/testo/commit/2c0f79083fca100c118beedaa15919afc60a492e))
* **Reflection:** Method `getAttributesFromCallStack()` can scan classes of called methods ([28af07b](https://github.com/php-testo/testo/commit/28af07b64c8e798b4c976ba8ba0688c983e3adce))
* **Testing:** Add `TestRunner` trait with `TestingSuite` attribute ([#36](https://github.com/php-testo/testo/issues/36)) ([da25a2a](https://github.com/php-testo/testo/commit/da25a2a4848b38d20fc9eaf462385d46a533afec))


### Code Refactoring

* **Application:** Accept only public methods with `void` return type when `#[Test]` is used for class ([#33](https://github.com/php-testo/testo/issues/33)) ([4c2f4a2](https://github.com/php-testo/testo/commit/4c2f4a225e8c30d5441e0a116d66e15bd3eb1244))

## [0.7.0](https://github.com/php-testo/testo/compare/0.6.6...0.7.0) (2026-01-18)


### ⚠ BREAKING CHANGES

* Restructure code

### Bug Fixes

* Store `invoker` property on `CaseDefinition` cloning ([634e65c](https://github.com/php-testo/testo/commit/634e65cbbddb768ba505f1d9371a22bce1d23636))


### Code Refactoring

* Configure interceptors order values ([634e65c](https://github.com/php-testo/testo/commit/634e65cbbddb768ba505f1d9371a22bce1d23636))
* Restructure code ([d0f537a](https://github.com/php-testo/testo/commit/d0f537a6d02ebcff590ef38c7fd383f07391bd87))

## [0.6.6](https://github.com/php-testo/testo/compare/0.6.5...0.6.6) (2026-01-17)


### Features

* Add `CaseInstance` interface and default implementation ([#78](https://github.com/php-testo/testo/issues/78)) ([754f351](https://github.com/php-testo/testo/commit/754f351e49c7f08f57272fe49fc66697a188ef96))
* **Assert:** Add `AssertArray::doesNotHaveKeys()` method ([58feee0](https://github.com/php-testo/testo/commit/58feee0572df1f4ef2d6ac4e64f2cbbcfb60b90f))
* **Assert:** Add `Iterable->notEmpty()` assertion ([f2d36c1](https://github.com/php-testo/testo/commit/f2d36c1207eb9ec0f4a7df5ed754529fe4ba08be))
* Classes marked with #[Test] now treat all public methods as tests ([#85](https://github.com/php-testo/testo/issues/85)) ([58feee0](https://github.com/php-testo/testo/commit/58feee0572df1f4ef2d6ac4e64f2cbbcfb60b90f))
* **Render:** Always render test description in CLI ([#87](https://github.com/php-testo/testo/issues/87)) ([71a54d8](https://github.com/php-testo/testo/commit/71a54d82187f509b33448584031bd2f21952b612))
* **Sample:** Add `name` parameter to DataSet attribute ([#70](https://github.com/php-testo/testo/issues/70)) ([ff6bd80](https://github.com/php-testo/testo/commit/ff6bd80b8f98d3ae2c0cb2a92f788e92d0d35dd9))


### Documentation

* Add link to the documentation site ([9526c67](https://github.com/php-testo/testo/commit/9526c675dcfa40dc98209144a1d853aad26a1358))

## [0.6.5](https://github.com/php-testo/testo/compare/0.6.4...0.6.5) (2026-01-05)


### Features

* **Filters:** Add DataProvider filtering by provider and dataset indices ([3541116](https://github.com/php-testo/testo/commit/3541116a48cc6e8b7774b25ed3bd61e51bfd275c))
* **Sample:** Add `DataSet` attribute ([#70](https://github.com/php-testo/testo/issues/70)) ([ea0b5ea](https://github.com/php-testo/testo/commit/ea0b5ea41fcda6bcd0d164e441725b87955924cb))
* **Sample:** Support `DataPointer` filter in Data Providers ([cc21b56](https://github.com/php-testo/testo/commit/cc21b56a94cce394e3b8fa730790d9fa78318046))


### Bug Fixes

* **DefinitionLocator:** Include file if other class loaders failed ([0c68d17](https://github.com/php-testo/testo/commit/0c68d17aad4406f8e282f97569ba5217414f3a6a))
* **Teamcity:** Correct order of test finish and warning messages in logger ([50ca951](https://github.com/php-testo/testo/commit/50ca9512ac153e20bc670710f45ef53e9c167e99))

## [0.6.4](https://github.com/php-testo/testo/compare/0.6.3...0.6.4) (2026-01-02)


### Bug Fixes

* Change autoloading paths priority ([#75](https://github.com/php-testo/testo/issues/75)) ([3644595](https://github.com/php-testo/testo/commit/3644595164891e4e37bf2a4e4365e4440fb641a7))

## [0.6.3](https://github.com/php-testo/testo/compare/0.6.2...0.6.3) (2026-01-01)


### Features

* **Teamcity:** Expose `Assertion History` for every test ([4d248b8](https://github.com/php-testo/testo/commit/4d248b88d336b400245b2cca2992bbd7e152d7a3))


### Code Refactoring

* Inject Attributed interceptors into main pipeline with order ([7121981](https://github.com/php-testo/testo/commit/712198114e0ab860c168ff2aa78bf63b47d7c271))

## [0.6.2](https://github.com/php-testo/testo/compare/0.6.1...0.6.2) (2025-12-30)


### Documentation

* **sample:** Add documentation for Sample module ([#63](https://github.com/php-testo/testo/issues/63)) ([d726b0e](https://github.com/php-testo/testo/commit/d726b0e1035759f08d66fb6c2ccd04c8832a6a8a))


### Code Refactoring

* Enhance inline test functionality ([#63](https://github.com/php-testo/testo/issues/63)) ([d726b0e](https://github.com/php-testo/testo/commit/d726b0e1035759f08d66fb6c2ccd04c8832a6a8a))

## [0.6.1](https://github.com/php-testo/testo/compare/0.6.0...0.6.1) (2025-12-30)


### Features

* **assert:** Add `every()` assertion method for iterable ([#59](https://github.com/php-testo/testo/issues/59)) ([70f6b36](https://github.com/php-testo/testo/commit/70f6b3655f33afa7c2a6022f25e08a246a7c2e7c))
* **assert:** implement `AssertObject` methods ([d1b0ad3](https://github.com/php-testo/testo/commit/d1b0ad3fe3503889d22b4fc4f8d6bcd5ae3d14d5))
* **interceptors:** Add InterceptorOptions with order and ConflictPolicy ([0f569e6](https://github.com/php-testo/testo/commit/0f569e68dbe74ca78dbed5c83a7317a1d19f7700))
* **tests:** Implement inline test functionality with TestInline attribute ([a75e8c2](https://github.com/php-testo/testo/commit/a75e8c2969d07c3bcd475f67a3ae91c624a6def7))


### Bug Fixes

* symfony console 8 support ([#60](https://github.com/php-testo/testo/issues/60)) ([6180ca7](https://github.com/php-testo/testo/commit/6180ca7f20a8a289b14705fd07cabe6e0053aa38))

## [0.6.0](https://github.com/php-testo/testo/compare/0.5.0...0.6.0) (2025-12-21)


### Features

* **assert:** Add `CompositeRecord`; ([498b50b](https://github.com/php-testo/testo/commit/498b50bc2c199642fa3e66fc6b211149f8f2e6bb))
* **assert:** implement `AssertArray` methods ([#57](https://github.com/php-testo/testo/issues/57)) ([c33d236](https://github.com/php-testo/testo/commit/c33d2367a443336b6c3673ea004670f3246043e9))
* **assert:** implement `AssertIterable` methods ([aeb4a1d](https://github.com/php-testo/testo/commit/aeb4a1ddb442d8e8b1ae1c1bce8747484cf83bc6))
* **assert:** implement additional methods for iterable assertions; ([c2df3d8](https://github.com/php-testo/testo/commit/c2df3d83c1fdafdea3dc915d0ad97d7be23767da))


### Code Refactoring

* **assert:** Add `Assertion` interface; ([b49ab89](https://github.com/php-testo/testo/commit/b49ab89ffb9b781b38650e7cc01bfbb526c4ff27))
* **assert:** Add `Expectation` interface; ([c1abbb7](https://github.com/php-testo/testo/commit/c1abbb71dbf40e1358969dfc172e61b1577d3c19))
* **assert:** Normalize interfaces signature and messages ([d213627](https://github.com/php-testo/testo/commit/d213627d18cc7a707381f0e9b150d93ae7290d58))
* **assert:** Replace `AssertTypeSuccess` with `AssertionComposite` in assertion classes ([7d939f6](https://github.com/php-testo/testo/commit/7d939f6f3b8bf8bcae5a27ceccf503f5232e1cf0))
* **assert:** Replace AssertException with Fail in failure handling ([bd37519](https://github.com/php-testo/testo/commit/bd37519c56c29d44e61b33d200d5558b6900207b))
* **assert:** Update namespace for Assertion and Expectation classes; ([f8859b5](https://github.com/php-testo/testo/commit/f8859b511a3585663fd5750702c8510c1694aef6))

## [0.5.0](https://github.com/php-testo/testo/compare/0.4.0...0.5.0) (2025-12-02)


### Features

* Add tests Invoker ([3fd1bdb](https://github.com/php-testo/testo/commit/3fd1bdbd8915c6fba578d6de9128376f26e55a43))


### Bug Fixes

* **TerminalLogger:** add visual output for DataProvider in terminal mode ([275336a](https://github.com/php-testo/testo/commit/275336a745f18c29704e0e27ab573af34cf9f27a))


### Code Refactoring

* rename interceptor classes to renderer for clarity ([81e70e3](https://github.com/php-testo/testo/commit/81e70e3a0c245a13dde506b029ae969982a228d4))
* Use `internal/testo` package instead of local implementation ([fac277b](https://github.com/php-testo/testo/commit/fac277b695bd768f230130dee18858228d8f8cd6))

## [0.4.0](https://github.com/php-testo/testo/compare/0.3.0...0.4.0) (2025-11-18)


### Features

* **App:** Implement plugin configuration system for service bindings ([146b4b5](https://github.com/php-testo/testo/commit/146b4b5458b9b00ebb0a79c4dffe4ded1515a2b2))
* **assert:** add `Assert::blank()` method ([#43](https://github.com/php-testo/testo/issues/43)) ([67bb937](https://github.com/php-testo/testo/commit/67bb937f70490bc8cdd145ef2e7084ef85a80c63))
* **assert:** add `Assert::float`, numeric 'lessThan' and 'lessThanOrEqual' ([#49](https://github.com/php-testo/testo/issues/49)) ([caa677e](https://github.com/php-testo/testo/commit/caa677ec53ae608adddfd794911f02ba15be9ff5))
* **assert:** add `Assert::int()` with `greaterThan` and `greaterThanOrEqual` ([a95ac13](https://github.com/php-testo/testo/commit/a95ac13f86fd7d04db72e2405ffd92565e50e457))
* **assert:** add `Assert::string()`, `Assert::string()->contains()` methods ([010cab1](https://github.com/php-testo/testo/commit/010cab175d9aac830a73e0fb4b60805a34ecb179))
* **Assert:** Add `Expect::leaks` ([14d5802](https://github.com/php-testo/testo/commit/14d5802899ee1e25a0de53bdd0e0c1b191c2f9b7))
* **assert:** Add `notContains()` method to assert string absence ([dba4a12](https://github.com/php-testo/testo/commit/dba4a12dcad36791dcbd6f21fdbba0478f944653))
* **assert:** add `NumericTrait` to store numeric assertions ([683ac2d](https://github.com/php-testo/testo/commit/683ac2d420f2bfefee983f5e30e1263a295dd340))
* **assert:** add AssertJson API ([dc07ba0](https://github.com/php-testo/testo/commit/dc07ba0574655b91e4bae2c3ab23e0b5ecad41ec))
* **assert:** add new assert Interfaces and methods for data types ([61b5e67](https://github.com/php-testo/testo/commit/61b5e670ac18ee93048bc97b7bf11cefb2bb70a8))
* **Assert:** add new assertion methods for array and iterable types ([1b3e43d](https://github.com/php-testo/testo/commit/1b3e43d958bfe07acb217e72eb522ae87ae65f46))
* **assert:** Extract ExpectedException interface; ([6b69628](https://github.com/php-testo/testo/commit/6b6962847e39d543a674b11fb5b810bdf39ae487))
* **assert:** Update `Expect::exception()` API ([da047f5](https://github.com/php-testo/testo/commit/da047f56d2a6c4539903eb48ec60322c8ea6381d))
* **DataProvider:** Support string method names in DataProvider attribute ([e785acd](https://github.com/php-testo/testo/commit/e785acde4a022cd475f7a788ec04b2251e1c576b))
* **Events:** Add Event Dispatcher Implementation ([a3dc17c](https://github.com/php-testo/testo/commit/a3dc17ca50a3ceb9ed88accd5bbf03fd56f9641e))
* **Events:** Add event dispatching for test dataset execution lifecycle ([be43918](https://github.com/php-testo/testo/commit/be439188edb97e9fbebaaeac6c447449276c7665))
* **Events:** Add test case and test suite event classes ([4ff59ce](https://github.com/php-testo/testo/commit/4ff59ce87eb7a59af0ee7321b8ad8075867f58cc))
* **Events:** Add Test events ([d7664d9](https://github.com/php-testo/testo/commit/d7664d94833a26b85baa191c45d2f880daf879e6))
* **Events:** Integrate event dispatching in test and case runners ([94172e6](https://github.com/php-testo/testo/commit/94172e61b078d1eed6d04514f60c6128ed54da9a))
* **Filter:** Add comprehensive filtering options for test execution ([fb7faf6](https://github.com/php-testo/testo/commit/fb7faf60dfb986f491c3671d7ebcbda322e2802a))
* **Filter:** Enhance filtering capabilities with path and name matching ([1107064](https://github.com/php-testo/testo/commit/110706477889159d2318f8d37d2afbab1121e514))
* **Path:** Add wildcard pattern matching ([d027c66](https://github.com/php-testo/testo/commit/d027c6654daae46b8d908dc5fdbc570904d38485))
* **render:** Add stack trace filtering for cleaner error output ([f9239a2](https://github.com/php-testo/testo/commit/f9239a293c4a7550acf2ddabea29185c2f120291))
* **SuiteProvider:** Implement filter functionality ([1111ee1](https://github.com/php-testo/testo/commit/1111ee1e3a017946a386bc2c051e1cfd895d4f17))
* **Tokenizer:** Add `TokenizedFile::getMethodsFQN()` ([0fd3a84](https://github.com/php-testo/testo/commit/0fd3a847e72ff8ca0a88ac10543e8508c2ac066a))


### Bug Fixes

* **assert:** Update type assertion methods to use `validateAndCreate()` ([c6f44ec](https://github.com/php-testo/testo/commit/c6f44ecc4ac0cf26f0b37bba3bcbc211219766c1))
* **renderer:** Add proper DataProvider support in Terminal renderer ([3de7ddd](https://github.com/php-testo/testo/commit/3de7ddd463b728136c3b45b9d853ba74cf671e2e))


### Documentation

* Add documentation about Event System ([58a840b](https://github.com/php-testo/testo/commit/58a840b66b53e6141dc859a92dcda7e70e32e68d))
* Add event naming convention documentation ([b4d5be7](https://github.com/php-testo/testo/commit/b4d5be73de3cbc53d2b7cae705cd5a7b340068f1))
* **cli, filter:** Add CLI and filtering documentation ([5913884](https://github.com/php-testo/testo/commit/59138844479c849cfcefc8eb3ca4c6e01601dcc7))


### Code Refactoring

* **assert:** Change constructors to public and rename `create()` methods to `validateAndCreate()` ([3c61a37](https://github.com/php-testo/testo/commit/3c61a37a94004529932af484c434e275962bd6e8))
* **assert:** Explode interfaces and implementation; ([a344c00](https://github.com/php-testo/testo/commit/a344c00d23117414d418f52bdf319bb47bf3d88d))
* **Assert:** Move `Assert::exception` and `::leaks` methods into `Expect::exception` and `Expect::notLeaks` ([b1e9fb5](https://github.com/php-testo/testo/commit/b1e9fb535cef6a88e9a75e38ad43d1eb88cbae05))
* **Assert:** Polish `Assert::string()` ([5ecb5dc](https://github.com/php-testo/testo/commit/5ecb5dc757a0e134036cbfbf5aaf45cb4e1cf5c8))
* **assert:** Rename `withNoPrevious()` to `withoutPrevious()` ([027f714](https://github.com/php-testo/testo/commit/027f714464639597283884c524e285949d5f8da3))
* **Container:** Fix aliases resolving in container; ([8805e9a](https://github.com/php-testo/testo/commit/8805e9ae0d3e6e10a949d1d1f7e91db92a19a596))
* **Events:** Rename `EventDispatcher`  to `EventListenerDispatcher` ([01bb202](https://github.com/php-testo/testo/commit/01bb202168c30d4206565cee2f4fa30255a054c6))
* **Render:** Add compact throwable formatting in Terminal ([f872a68](https://github.com/php-testo/testo/commit/f872a68f5f39f20169d4f9d8d4f00c9c699e6997))
* **renderer:** Migrate Teamcity renderer to events ([3e5c58d](https://github.com/php-testo/testo/commit/3e5c58dac051c131c2a16922dd7df46f7c5cd00a))
* **renderer:** Migrate Terminal renderer to events ([#46](https://github.com/php-testo/testo/issues/46)) ([23c05bb](https://github.com/php-testo/testo/commit/23c05bbc99c21733c79167a6ecdf864412b090ec))

## [0.3.0](https://github.com/php-testo/testo/compare/0.2.0...0.3.0) (2025-11-02)


### Features

* Add attributes to all test info DTOs ([9fdd418](https://github.com/php-testo/testo/commit/9fdd41838702fa889c081c4ff09ea4dfac4403b0))
* Add DataProvider attribute and interceptor ([e18f8b2](https://github.com/php-testo/testo/commit/e18f8b2277efca75170e92bd71d704cba61db403))
* Add description field to Test attribute ([d00e60d](https://github.com/php-testo/testo/commit/d00e60d0ca03d731e2e1c317964ffb4c67fff732))
* **assert:** Add Fail expectation; ([be1e011](https://github.com/php-testo/testo/commit/be1e011b4bd3a158ae51e61102297685d6ae03b6))
* **assert:** Introduce `StateNotFound` exception for missing test state ([e9e311c](https://github.com/php-testo/testo/commit/e9e311cf022f58856a497bbd034096f911f21200))
* **config:** Add `InflectableConfig` attribute to determine config classes that should be hydrated from user input or configs ([3dc0c93](https://github.com/php-testo/testo/commit/3dc0c93f8c1dad1c65a7d0a41934de389ae184f3))
* make data provider attribute repeatable ([#35](https://github.com/php-testo/testo/issues/35)) ([363602a](https://github.com/php-testo/testo/commit/363602aa2b8a13c1d95388fb280618937f2546fd))


### Documentation

* Add tests/README.md ([3e1faff](https://github.com/php-testo/testo/commit/3e1faffe569b80d26285ca9192f2cb592620f162))
* **readme:** Update installation command, include `--dev` flag ([dddf2b3](https://github.com/php-testo/testo/commit/dddf2b353b339e8e32635550b57702004f124da9))


### Code Refactoring

* **assert:** Convert ObjectTrackerInterceptor into Expectation ([930fb8f](https://github.com/php-testo/testo/commit/930fb8f11aea86751b25af94a3833fcb996127b6))
* **assert:** Return `ExpectedException` from `Assert::exception()` ([3bbaf92](https://github.com/php-testo/testo/commit/3bbaf92b8ddec319fa0e6e5b75edee4e672c2639))
* **assert:** Unhardcode exception expectations ([6855245](https://github.com/php-testo/testo/commit/6855245ca7fb7f364303405bc91af27c4b45d43f))
* **AttributesInterceptor:** map function attributes into TestInfo and CaseInfo ([2e2dee7](https://github.com/php-testo/testo/commit/2e2dee796780d737042237de0b1a35e34d93c1b1))
* **CaseRunner, SuiteRunner:** handle test execution errors ([0d93f08](https://github.com/php-testo/testo/commit/0d93f084ee98d610d0a44464a7b58f0c789b7cfb))
* **formatter:** Add suffix with dataset in Teamcity renderer ([f5d4ca1](https://github.com/php-testo/testo/commit/f5d4ca1c8bd1f3ecd87d831b1ec01fd4e33300f8))
* Rename namespace for DataProvider feature to `Sample` ([bee6b1f](https://github.com/php-testo/testo/commit/bee6b1f9b44805a65ce5b420e1c8b1941bbc0f64))
* **renderer:** Support data providers in Teamcity renderer ([8794e7e](https://github.com/php-testo/testo/commit/8794e7e4de91ee145ca645572a7db4e42c8fa6ae))
* **renderer:** Support data providers in Terminal renderer ([cea17b2](https://github.com/php-testo/testo/commit/cea17b2170790f57930fbcad8ab2fba4d697ab63))
* streamline failure handling and remove deprecated interceptors ([cd32d42](https://github.com/php-testo/testo/commit/cd32d420f372d3fb9ac67e1561b5ea8668fa77d6))

## [0.2.0](https://github.com/php-testo/testo/compare/0.1.0...0.2.0) (2025-10-29)


### Features

* Add `ConfigInflector` with attributes ([e8cad3e](https://github.com/php-testo/testo/commit/e8cad3e1a011ba7d2d2b5a59c671e1d34bc3c38c))
* Add `Inflector` support in Container ([585213a](https://github.com/php-testo/testo/commit/585213afa285ad02b4da7fdbc8a4f5f6fca714b4))
* **assert:** add `Assert:equal()`, `Assert::notEqual()` ([eb3da87](https://github.com/php-testo/testo/commit/eb3da877e1b225cee86369f19098f235b4ee0f1b))
* Process `--config` flag; ([e38f5a5](https://github.com/php-testo/testo/commit/e38f5a5ae73e41a0bd8286f668b037d5c24724c3))


### Documentation

* **README:** Add configuration example ([82e7881](https://github.com/php-testo/testo/commit/82e788145c56e07ee861fdd93ddcab2ad5f2e189))
* **README:** Add section on running tests and writing test examples ([97643f0](https://github.com/php-testo/testo/commit/97643f0b3adf5392e419bfa3c3f5336f97cbb2d1))
* **README:** Enhance introduction with description of Testo framework ([73ac506](https://github.com/php-testo/testo/commit/73ac506e1cf4982d72e13d401e4fa563ba919e41))
* Update README ([c42b58e](https://github.com/php-testo/testo/commit/c42b58e73f7b81c9bb85f48739ea1615fef8dd70))
* Update README with new logo and support links ([1adf91c](https://github.com/php-testo/testo/commit/1adf91cc545a9c2a79fa68c59630cbc3f6839782))


### Code Refactoring

* **Assert:** rename `equal` to `equals` ([1bdbca2](https://github.com/php-testo/testo/commit/1bdbca2ddac6f10bd57480e83b89cbe58e6b8291))
* Merge Application and Bootstrap; ([247fa05](https://github.com/php-testo/testo/commit/247fa057a64ff0c8770248d77b654bba568e2a24))
