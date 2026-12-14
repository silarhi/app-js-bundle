# CLAUDE.md

This file provides guidance for Claude Code when working on the App JS Bundle project.

## Project Overview

App JS Bundle is the Symfony companion of [`@silarhi/app-js`](https://github.com/silarhi/app-js), the front-end
orchestrator of SILARHI's server-rendered apps (`~/Sites/silarhi/app-js`). It gives the PHP side of what the JavaScript
side reads:

- `load_page()`, the Twig function rendering the `data-page` / `data-page-params` attributes of app-js's `data-page`
  listener, with form views, dates, enum cases and translatable messages converted to what a page reads;
- `app-js:dump-enums`, `app-js:dump-constants` and `app-js:dump-forms`: the PHP enums marked `#[EnumToJs]`, the public
  constants of the classes marked `#[ConstantsToJs]` and the shapes of the form types marked `#[FormToJs]`, dumped as
  TypeScript (or JavaScript) files that the application commits, for `formView<Shape>()` to check form paths and choice
  values when compiling; `app-js:dump` runs them all, with `--check` and `--strict` for the CI;
- `FormViolations` / `FormViolationsResponse`: the errors of a form keyed by the paths `formView()` reads, for
  `postForm()` and `showViolations()` of `@silarhi/app-js`.

The two packages are released side by side (both 1.0.0 on 2026-12-10). A change to the shape syntax, the `data-page`
attributes or the violations JSON goes in both.

## Tech Stack

- **Language**: PHP 8.2+ (no typed class constants, no `new X()->`, no readonly anonymous class in `src/`)
- **Runtime**: `symfony/console`, `symfony/filesystem`, `symfony/finder`, `symfony/http-foundation`, `symfony/string`
  (^6.4 || ^7.0 || ^8.0), `psr/container` (the locator of the form variant providers)
- **Dev only, for the bundle class**: `symfony/framework-bundle`, `symfony/dependency-injection`, `symfony/config`,
  `symfony/http-kernel` (`conflict` keeps them at 6.4+): installing the package does not need them
- **Optional**: `twig/twig` 3.8+ (`load_page()`), `symfony/form` (the form shapes, `FormViolations`),
  `symfony/translation` (a translatable message param of `load_page()`, a translatable result of an enum method),
  `symfony/doctrine-bridge` (the entity fields of the dumped forms, built without their choices)
- **Tests**: `symfony/twig-bundle`, `symfony/security-csrf`, `symfony/error-handler`, Doctrine ORM/DBAL/persistence
  (an `EntityType` with an unreachable database driver)

## Repository Structure

```
src/
├── Attribute/          # EnumToJs (name, methods), ConstantsToJs (name), FormToJs (name, options, matrix, variants,
│                       #   dynamic, optional)
├── Command/            # DumpCommand (app-js:dump: runs the others in the same application, --check, --strict),
│                       #   DumpEnumsCommand, DumpConstantsCommand, DumpFormsCommand (@internal), each with --check
├── Constants/          # ConstantsDumper (one module per class, fromDirectories()), ConstantsCollector (@internal:
│                       #   by module name, duplicates)
├── Exception/          # AppJsExceptionInterface, implemented by every exception of the bundle, each extending
│                       #   the SPL exception thrown before 1.1 (see Domain Exceptions)
├── DependencyInjection/ # @internal compiler passes: EnumToJsPass, ConstantsToJsPass (tagged definitions + the
│                       #   "paths" directories), FormToJsPass (form.type services carrying #[FormToJs], their providers)
├── Enum/               # EnumDumper (one module per enum, fromDirectories()), EnumCollector (@internal: by module name,
│                       #   checks the dumped methods)
├── Finder/             # MarkedClassFinder (@internal): the classes of directories carrying an attribute
├── Form/               # FormShapeDumper (@internal: builds every variant, merges the shapes), FormShapeDump (files,
│   │                   #   warnings, notices), FormViolations (public: the errors by formView() path)
│   ├── Extension/      # EntityWithoutChoicesTypeExtension: EntityType without choices nor id reader, on the dump's
│   │                   #   own form factory only
│   ├── Shape/          # FormShapeBuilder (FormView → ShapeNode), ShapeNode (field, group, collection; merge,
│   │                   #   withOptional), ShapeKind, FormShapeRenderer (TypeScript, Biome's formatting)
│   └── Variant/        # FormVariant, FormVariantProviderInterface (public), MatrixFormVariantProvider (@internal:
│                       #   options × matrix × provider, 64 builds at most)
├── Http/               # FormViolationsResponse (a 422 JsonResponse of FormViolations::collect())
├── Twig/               # AppJsExtension (load_page)
├── Writer/             # Format (ts, js), GeneratedFilesWriter (write, getChanges, getDiff: the output directory
│                       #   belongs to the dump), LineDiff (the -v diff), Literal (a PHP value as a frozen JS literal),
│                       #   TypeScript (quoting, keys)
└── SilarhiAppJsBundle.php # AbstractBundle: configuration tree, services, autoconfiguration of the attributes
tests/                  # PHPUnit tests mirroring src/ ("unit" suite); Command/StandaloneDumpTest builds the dumpers and
                        #   commands by hand (the docs' "Without the bundle"); the DependencyInjection/ tests carry
                        #   #[Group('bundle')]; Functional/BundleTest boots Fixtures/TestKernel ("functional" suite);
                        #   Fixtures/ (enums, constants, form types, invalid attributes, TypedConstants for PHP 8.3+)
docs/                   # The documentation site (app-js-bundle.silarhi.dev), on @silarhi/docs-kit
```

## Build & Test Commands

```bash
# Install dependencies (pnpm install also installs the Git hooks)
composer install
pnpm install

# Run tests
vendor/bin/phpunit

# The lowest dependencies, on the lowest PHP (composer.lock is not committed)
PATH=/opt/homebrew/opt/php@8.2/bin:$PATH composer update --prefer-lowest
PATH=/opt/homebrew/opt/php@8.2/bin:$PATH vendor/bin/phpunit --no-coverage

# Static analysis (level: max)
vendor/bin/phpstan analyse

# Code style check / fix
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/php-cs-fixer fix

# Code modernization check (not run in CI)
vendor/bin/rector process --dry-run

# composer.json validation + normalization check
composer validate --strict
composer normalize --dry-run

# Documentation site
cd docs && pnpm install && pnpm build
```

`tests/bootstrap.php` removes `var/cache`: a container compiled by a previous run would skip the bundle's extension
and passes.

## CI/CD

- **Laminas CI Matrix Action** (`.github/workflows/continuous-integration.yml`, the same file in every SILARHI
  package): PHPUnit on every PHP of the `composer.json` range with the lowest and the latest dependencies, PHPStan,
  PHP CS Fixer. It runs on pull requests and pushes to `main` / `*.x`, not on tags.
- `.laminas-ci.json`: `pcov`; no PHPUnit on 8.6 (no pcov there yet), its platform requirements ignored; additional
  checks on the lowest PHP with the latest dependencies: "Composer validate & normalize", "PHPUnit without the bundle
  dependencies" (removes `symfony/framework-bundle`, `symfony/twig-bundle`, `symfony/config`,
  `symfony/dependency-injection`, `symfony/http-kernel`, checks they are gone, runs the `unit` suite without the
  `bundle` group), and "PHPStan on the latest PHP" pinned to 8.5. Ignore a PHPStan error inline with
  `@phpstan-ignore`, or in `phpstan.neon` with `reportUnmatched: false` when only one of the two runs reports it.
- The `CI passed` job is the only required check of the `main` ruleset; coverage goes to the `badges` branch through
  `silarhi/.github`'s `coverage-report.yml`.
- `.github/workflows/docs.yml`: the reusable `silarhi/docs-kit` workflow builds `docs/` on pull requests touching it
  or `CHANGELOG.md`, and deploys it to GitHub Pages from `main`.
- pnpm is the package manager (root for the Git hooks, `docs/` for the site, each with its own lockfile and
  `pnpm-workspace.yaml`): `packageManager` pins its version, `allowBuilds` lists the dependencies allowed to run
  install scripts.

## Architecture Notes

- **No framework at runtime.** Only `SilarhiAppJsBundle.php` and `DependencyInjection/` use the DI and Config
  components; everything an application builds by hand (`EnumDumper`, `ConstantsDumper`, `GeneratedFilesWriter`,
  `AppJsExtension`, `DumpCommand`, `DumpEnumsCommand`, `DumpConstantsCommand`, `FormViolations`,
  `FormViolationsResponse`) stays free of them and of the bundle class's constants. `fromDirectories()` on the two
  dumpers runs the same `MarkedClassFinder` + collector checks as the passes. The form shapes stay with the bundle:
  `FormShapeDumper` needs the form registry and the providers' locator.
- **Enums and constants are found through autoconfiguration.** `loadExtension()` registers `#[EnumToJs]` and
  `#[ConstantsToJs]` for autoconfiguration, which tags the definitions of the application's resources
  (`silarhi_app_js.enum`, `silarhi_app_js.constants`). Symfony marks enums `container.excluded`, so the passes read
  `getDefinitions()`, not `findTaggedServiceIds()`. Symfony 6.4 to 7.2 registers no enum: `enums.paths` (and
  `constants.paths` for classes no resource loads) are scanned by the passes, which add a `DirectoryResource` per
  directory so a new file rebuilds the container. The dumpers' `$enums` / `$classes` / `$methods` arguments are
  `AbstractArgument`s the passes replace.
- **Form types are found by their `form.type` tag.** `FormToJsPass` reads `#[FormToJs]` on each, names the interface
  (`<Type minus "Type">Form`), validates `options` / `matrix` (`MatrixFormVariantProvider::validate()`) and `optional`,
  registers a variant provider outside the application's resources on the fly (autowired), wraps it in a
  `MatrixFormVariantProvider` when the attribute has options or a matrix, and passes them as a service locator. Without
  FrameworkBundle's form integration (`form.factory`, `form.registry`), it removes the dumper and `app-js:dump-forms`.
- **A form is built once per variant, and the shapes merged.** `FormShapeDumper` uses its own form factory (the
  registry's extensions + `EntityWithoutChoicesTypeExtension`), so the application's entity fields keep their choices
  while the dump never queries the database. Without data, a build gets the form's empty data, computed from the
  resolved options on a bare `FormType` of the same `data_class` (neither `buildForm()` nor `PRE_SET_DATA` runs), and
  only an object counts; a failing `empty_data` is a `-v` notice. CSRF is turned off. A field missing from a build
  becomes optional; two builds giving different node kinds fail. `PRE_SET_DATA` listeners outside `Symfony\` with no
  data build are a warning (`dynamic: false` silences it, `--strict` fails on it). An embedded type dumped too, with an
  equal shape, becomes a reference to its interface.
- **The output matches Biome.** `EnumDumper`, `Literal` and `FormShapeRenderer` write what Biome writes (120 columns,
  single quotes, no semicolons, a long declaration broken after `=`), so a Biome hook on the dumped files never makes
  `--check` fail. Floats use the shortest JSON notation, `INF` / `NAN` are `Infinity` / `NaN`.
- **An output directory belongs to its dump.** `GeneratedFilesWriter` writes only the files that changed and removes
  the files of its extension (`ts`, `js`, `d.ts`) the dump no longer returns; `getChanges()` is `--check`, `getDiff()`
  (through `LineDiff`) the `-v` diff, written raw since a type argument looks like a console tag.
- **`load_page()`** JSON-encodes the page ids as a list and the params as an object (`{}` when empty), with slashes and
  Unicode unescaped, then escapes them for an HTML attribute. The translator is optional (`nullOnInvalid`): a
  translatable param without it is a `MissingDependencyException`.
- **Optional services** (`AppJsExtension`, the form dumper) are registered with `class_exists()` /
  `interface_exists()`, not `ContainerBuilder::willBeAvailable()`, which ignores the root package's dev dependencies.

## Domain Exceptions

Every exception the bundle throws implements `Exception\AppJsExceptionInterface` (extends `Throwable`), so an
application catches them all with one type. Never throw a bare SPL exception from `src/`: throw one of these, or add a
class. Each one extends the SPL exception thrown in its place before 1.1, with the same message, so the `catch` blocks
written against 1.0 still catch it; a new throw site keeps the parent of the class it uses. Exceptions of Symfony or
of the application's code (a form factory, an enum method) are wrapped only where they were before.

| Exception                    | Extends                    | Thrown when                                                                                                                                                                                                                                            |
| ---------------------------- | -------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `DuplicateNameException`     | `InvalidArgumentException` | Container build or `fromDirectories()`: two enums, two classes of constants or two form types with the same module or interface name (`EnumCollector`, `ConstantsCollector`, `FormToJsPass`)                                                           |
| `InvalidAttributeException`  | `InvalidArgumentException` | Container build or `fromDirectories()`: an `#[EnumToJs]` method the dump cannot call, an attribute on the wrong kind of class, invalid `#[FormToJs]` options, matrix (> 64 builds, `MatrixFormVariantProvider::validate()`), variants or optional path |
| `UnsupportedValueException`  | `InvalidArgumentException` | Dump: a value without JavaScript literal (`Literal::render()`), wrapped with the constant or the enum method at fault                                                                                                                                  |
| `DuplicateExportException`   | `LogicException`           | Dump: an enum method export already taken by the module, its value type or another method                                                                                                                                                              |
| `FormBuildException`         | `LogicException`           | Dump: a form type without variant, variants from no `FormVariantProviderInterface`, a form the factory cannot build with a variant (wraps the factory's exception)                                                                                     |
| `FormShapeException`         | `LogicException`           | Dump: variants that disagree on the kind of a node, an optional path in no build (`ShapeNode::merge()` / `withOptional()`, wrapped by `FormShapeDumper`)                                                                                               |
| `MissingDependencyException` | `LogicException`           | `load_page()`: a translatable param without translator; `app-js:dump` without its console application                                                                                                                                                  |

The docs list them in `docs/src/content/docs/reference/errors.md`, and `tests/Exception/ExceptionsTest.php` their
parents: keep the three in sync.

## Coding Conventions

- Strict types everywhere: `declare(strict_types=1)` and the SILARHI license header in all PHP files
- PSR-4 autoloading under `Silarhi\AppJsBundle\`
- Code style enforced by PHP-CS-Fixer (`.php-cs-fixer.dist.php`): `@Symfony` and `@Symfony:risky`
- Static analysis enforced by PHPStan (`phpstan.neon`) at **level max**, with strict-rules, phpunit and symfony
  extensions; `tests/Fixtures/TypedConstants` is excluded (PHP 8.3 syntax)
- Code modernization managed by Rector (`rector.php`): PHP sets from the composer floor, deadCode, codeQuality,
  typeDeclarations; `tests/Fixtures/Dumper` is skipped (listeners of every callable kind on purpose), and so is
  `GetFiltersAndFunctionsToAsTwigAttributeRector` (`#[AsTwigFunction]` needs Symfony 7.3+)
- Enum cases in PascalCase (`TypeScript`, `JavaScript`)
- Classes not meant for users carry `@internal`; the public API is listed in the docs' services reference

### Dependency Constraints

- **Wide ranges**: every `symfony/*` constraint covers `^6.4 || ^7.0 || ^8.0`, so the CI matrix tests from the lowest
  to the latest supported versions. Renovate widens them, never raises their floor (`renovate.json`); the `php` floor
  is never touched by Renovate.
- **No framework at runtime**: `symfony/framework-bundle`, `dependency-injection`, `config` and `http-kernel` stay in
  `require-dev` + `conflict` (< 6.4) + `suggest`. A test needing them gets `#[Group('bundle')]` or goes in
  `tests/Functional/`.
- **QA tools** (composer-normalize, php-cs-fixer, `phpstan/*`, phpunit, rector) are bumped with `composer bump:tools`.
  `config.bump-after-update` is left out on purpose: `require-dev` holds integrations whose floors the lowest jobs test.
- **Floors**: `twig/twig` is kept at 3.8+ by `conflict`. Check a floor change with
  `composer update --prefer-lowest && vendor/bin/phpunit` on PHP 8.2.

## Documentation

**Document a change in `docs/`, never by growing the README.** The site (app-js-bundle.silarhi.dev) holds the guides
and the reference: configuration (`reference/configuration.mdx`, YAML and PHP tabs), attributes, commands, Twig,
services and classes, errors. `README.md` stays a landing page: touch its features list or quick start only when they
change. Follow the docs-kit writing guide (`~/Sites/silarhi/docs-kit/site/src/content/docs/theme/writing.md`), and
check that `cd docs && pnpm build` passes (it validates every internal link).

For a public API change, also update this file (Repository Structure, Architecture Notes, Domain Exceptions), the
PHPDoc blocks, and `CHANGELOG.md`: an entry under the next release, never a bare `[Unreleased]` section
(`## [X.Y.Z] - Unreleased`, the next major for a BC break, with its `[X.Y.Z]: …/compare/vA.B.C...vX.Y.Z` link
line), in [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) sections. Skip dependency bumps, CI and tooling
changes.

## Releases

Follow the `silarhi-package-release` skill: the CHANGELOG section dated, a lightweight tag `vX.Y.Z` on `origin/main`
once CI is green, and a GitHub release whose notes follow the CHANGELOG entry. Packagist updates from the GitHub hook;
the docs site shows the new version once the CHANGELOG change reaches `main`.

## Common Patterns

- **A new dumped kind**: an attribute in `Attribute/`, a dumper with `getFiles()` / `getExtension()` (and
  `fromDirectories()` when it needs no container), a command following `DumpEnumsCommand` (`--check`, `-v` diff), its
  name in `DumpCommand::COMMANDS`, a compiler pass replacing the dumper's `AbstractArgument`, an option node in
  `SilarhiAppJsBundle::configure()`, a guide and the reference pages in `docs/`.
- **A new `load_page()` conversion**: a `match` arm in `AppJsExtension::normalizeParam()`, the table of
  `docs/src/content/docs/reference/twig.md`.
- **A new JavaScript value**: `Writer\Literal::render()`, used by the constants and the enum methods.
- **Bundle configuration**: all options are defined in `SilarhiAppJsBundle::configure()` and wired in
  `SilarhiAppJsBundle::loadExtension()`.
