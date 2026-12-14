---
paths:
    - 'composer.json'
    - 'renovate.json'
    - 'tests/Functional/**'
---

# Dependency Constraints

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
