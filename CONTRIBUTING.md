# Contributing

Bug reports and feature requests go to the [issue tracker](https://github.com/silarhi/app-js-bundle/issues), changes
to a pull request against `main`.

## Setup

```bash
composer install
pnpm install # Git hooks: lint-staged formats the staged files on commit
```

## Quality checks

The CI runs PHPUnit on every supported PHP version, with the lowest and the latest dependencies, and PHPUnit without
the bundle dependencies. PHPStan runs on the lowest and on the latest PHP; PHP CS Fixer and the `composer.json` checks
run once. It does not run Rector: run it locally before opening a pull request.

```bash
# Tests
vendor/bin/phpunit --no-coverage

# The lowest dependencies, on the lowest PHP (composer.lock is not committed)
composer update --prefer-lowest
vendor/bin/phpunit --no-coverage

# Static analysis (level: max)
vendor/bin/phpstan analyse

# Code style (drop --dry-run --diff to fix)
vendor/bin/php-cs-fixer fix --dry-run --diff

# Code modernization (drop --dry-run to apply)
vendor/bin/rector process --dry-run

# composer.json
composer validate --strict
composer normalize --dry-run
```

## Documentation

The site, [app-js-bundle.silarhi.dev](https://app-js-bundle.silarhi.dev), is built from [`docs/`](docs) with
[@silarhi/docs-kit](https://github.com/silarhi/docs-kit): document a change there, not in the README.

```bash
cd docs
pnpm install
pnpm dev
```
