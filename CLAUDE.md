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

## Topic Rules

Detailed conventions live in `.claude/rules/` and load automatically when a matching file is read. When planning or
starting something new before opening such a file, read the rule first.

| Rule                 | Covers                                                            | Loads with                                                               |
| -------------------- | ----------------------------------------------------------------- | ------------------------------------------------------------------------ |
| `ci.md`              | Laminas CI matrix, extra checks, `CI passed`, docs workflow, pnpm | `.github`, `.laminas-ci.json`, `phpstan.neon`, `package.json`, …         |
| `enums-constants.md` | Enum and constants discovery, the passes, `paths`                 | `src/Enum`, `src/Constants`, `src/Finder`, their passes and tests        |
| `form-shapes.md`     | `FormToJsPass`, variants, one build per variant, merging          | `src/Form`, `FormToJsPass`, `tests/Form`, `tests/Fixtures/{Form,Dumper}` |
| `writer-output.md`   | Biome-shaped output, `GeneratedFilesWriter`, `Literal`            | `src/Writer`, the dumpers, `FormShapeRenderer`, `tests/Writer`           |
| `twig-load-page.md`  | `load_page()` encoding, translator, a new conversion              | `src/Twig`, `tests/Twig`, docs `reference/twig.md`                       |
| `exceptions.md`      | Each exception, its SPL parent, when it is thrown                 | `src/Exception`, `tests/Exception`, docs `reference/errors.md`           |
| `dependencies.md`    | Version ranges, Renovate, dev-only framework, floors              | `composer.json`, `renovate.json`, `tests/Functional`                     |
| `documentation.md`   | Docs site vs README, CHANGELOG, a public API change               | `docs`, `README.md`, `CHANGELOG.md`                                      |

Applies everywhere, even outside those paths:

- **Exceptions**: never throw a bare SPL exception from `src/`; every exception implements
  `Exception\AppJsExceptionInterface` (see `exceptions.md`).
- **Docs**: a change is documented in `docs/`, never by growing the README; a public API change also updates the
  PHPDoc, `CHANGELOG.md` (under the next release, never `[Unreleased]`) and this file or its rule (see
  `documentation.md`).
- **Dependencies**: the framework packages stay dev-only; a test needing them gets `#[Group('bundle')]` or goes in
  `tests/Functional/` (see `dependencies.md`).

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

## Architecture Notes

- **No framework at runtime.** Only `SilarhiAppJsBundle.php` and `DependencyInjection/` use the DI and Config
  components; everything an application builds by hand (`EnumDumper`, `ConstantsDumper`, `GeneratedFilesWriter`,
  `AppJsExtension`, `DumpCommand`, `DumpEnumsCommand`, `DumpConstantsCommand`, `FormViolations`,
  `FormViolationsResponse`) stays free of them and of the bundle class's constants. `fromDirectories()` on the two
  dumpers runs the same `MarkedClassFinder` + collector checks as the passes. The form shapes stay with the bundle:
  `FormShapeDumper` needs the form registry and the providers' locator.
- **Optional services** (`AppJsExtension`, the form dumper) are registered with `class_exists()` /
  `interface_exists()`, not `ContainerBuilder::willBeAvailable()`, which ignores the root package's dev dependencies.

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

## Releases

Follow the `silarhi-package-release` skill: the CHANGELOG section dated, a lightweight tag `vX.Y.Z` on `origin/main`
once CI is green, and a GitHub release whose notes follow the CHANGELOG entry. Packagist updates from the GitHub hook;
the docs site shows the new version once the CHANGELOG change reaches `main`.

## Common Patterns

- **A new dumped kind**: an attribute in `Attribute/`, a dumper with `getFiles()` / `getExtension()` (and
  `fromDirectories()` when it needs no container), a command following `DumpEnumsCommand` (`--check`, `-v` diff), its
  name in `DumpCommand::COMMANDS`, a compiler pass replacing the dumper's `AbstractArgument`, an option node in
  `SilarhiAppJsBundle::configure()`, a guide and the reference pages in `docs/`.
- **Bundle configuration**: all options are defined in `SilarhiAppJsBundle::configure()` and wired in
  `SilarhiAppJsBundle::loadExtension()`.
