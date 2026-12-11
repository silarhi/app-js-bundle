<p align="center">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/packagist/v/silarhi/app-js-bundle?style=for-the-badge&label=stable&color=0d6efd&labelColor=1a1a2e">
        <img src="https://img.shields.io/packagist/v/silarhi/app-js-bundle?style=for-the-badge&label=stable&color=0d6efd" alt="Latest Stable Version">
    </picture>
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/packagist/dt/silarhi/app-js-bundle?style=for-the-badge&color=198754&labelColor=1a1a2e">
        <img src="https://img.shields.io/packagist/dt/silarhi/app-js-bundle?style=for-the-badge&color=198754" alt="Total Downloads">
    </picture>
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/packagist/l/silarhi/app-js-bundle?style=for-the-badge&color=6f42c1&labelColor=1a1a2e">
        <img src="https://img.shields.io/packagist/l/silarhi/app-js-bundle?style=for-the-badge&color=6f42c1" alt="License">
    </picture>
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/packagist/php-v/silarhi/app-js-bundle?style=for-the-badge&color=777bb4&labelColor=1a1a2e">
        <img src="https://img.shields.io/packagist/php-v/silarhi/app-js-bundle?style=for-the-badge&color=777bb4" alt="PHP Version">
    </picture>
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/github/actions/workflow/status/silarhi/app-js-bundle/continuous-integration.yml?style=for-the-badge&label=CI&color=20c997&labelColor=1a1a2e">
        <img src="https://img.shields.io/github/actions/workflow/status/silarhi/app-js-bundle/continuous-integration.yml?style=for-the-badge&label=CI&color=20c997" alt="CI Status">
    </picture>
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2Fsilarhi%2Fapp-js-bundle%2Fbadges%2Fcoverage.json&style=for-the-badge&labelColor=1a1a2e">
        <img src="https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2Fsilarhi%2Fapp-js-bundle%2Fbadges%2Fcoverage.json&style=for-the-badge" alt="Coverage">
    </picture>
</p>

<h1 align="center">App JS Bundle</h1>

<p align="center">
    <strong>The PHP companion to <a href="https://github.com/silarhi/app-js">@silarhi/app-js</a> for Symfony.</strong><br>
    <code>load_page()</code>, PHP enums and constants as TypeScript modules, and form shapes that check <code>formView()</code> paths when compiling.
</p>

<p align="center">
    📖 <a href="https://app-js-bundle.silarhi.dev"><strong>Documentation</strong></a>
</p>

---

## Features

- **Page modules**: `load_page()`, the Twig function behind the `data-page` listener, with forms, dates, enums and
  translatable messages as params
- **Enums**: `app-js:dump-enums`, the PHP enums marked `#[EnumToJs]` as TypeScript or JavaScript modules, with the
  type of their values and the results of their methods
- **Constants**: `app-js:dump-constants`, the public constants of the classes marked `#[ConstantsToJs]`, so a limit
  lives in one place
- **Form shapes**: `app-js:dump-forms`, the shape of the form types marked `#[FormToJs]`, for `formView<Shape>()` to
  check form paths and choice values when compiling
- **Form errors**: `FormViolations` and `FormViolationsResponse`, the errors of a form keyed by the paths `formView()`
  reads
- **Checked in CI**: `app-js:dump --check --strict` runs every dump and fails when a file is out of date

## Requirements

- PHP 8.2+
- Symfony 6.4, 7.x or 8.x: the bundle class is optional, see
  [without the bundle](https://app-js-bundle.silarhi.dev/getting-started/installation/#without-the-bundle)
- Optional: Twig 3.8+ for `load_page()`, `symfony/form` for the form shapes and errors

## Installation

```bash
composer require silarhi/app-js-bundle
```

## Quick start

```php
// src/Enum/LeaseStatus.php
namespace App\Enum;

use Silarhi\AppJsBundle\Attribute\EnumToJs;

#[EnumToJs]
enum LeaseStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
}
```

```bash
php bin/console app-js:dump
```

```twig
{# templates/lease/show.html.twig #}
<div {{ load_page('lease', {status: lease.status}) }}></div>
```

```ts
// assets/js/pages/lease.ts
import { definePage } from '@silarhi/app-js'
import LeaseStatus from '@/js/enums/LeaseStatus' // dumped to assets/js/enums/LeaseStatus.ts

export default definePage(({ container, status }) => {
    container.classList.toggle('lease-active', status === LeaseStatus.Active)
})
```

## Documentation

Everything else is on **[app-js-bundle.silarhi.dev](https://app-js-bundle.silarhi.dev)**:

- [Installation](https://app-js-bundle.silarhi.dev/getting-started/installation/), [without the bundle](https://app-js-bundle.silarhi.dev/getting-started/installation/#without-the-bundle) included
- [Loading page modules](https://app-js-bundle.silarhi.dev/guides/pages/) with `load_page()`
- [Dumping enums](https://app-js-bundle.silarhi.dev/guides/enums/) and [constants](https://app-js-bundle.silarhi.dev/guides/constants/)
- [Typing form paths](https://app-js-bundle.silarhi.dev/guides/form-shapes/), [form variants](https://app-js-bundle.silarhi.dev/guides/form-variants/) and [returning form errors](https://app-js-bundle.silarhi.dev/guides/form-errors/)
- [JavaScript instead of TypeScript](https://app-js-bundle.silarhi.dev/guides/javascript/), [checking the dumps in CI](https://app-js-bundle.silarhi.dev/guides/continuous-integration/)
- Reference: [configuration](https://app-js-bundle.silarhi.dev/reference/configuration/), [attributes](https://app-js-bundle.silarhi.dev/reference/attributes/), [commands](https://app-js-bundle.silarhi.dev/reference/commands/), [Twig](https://app-js-bundle.silarhi.dev/reference/twig/), [services and classes](https://app-js-bundle.silarhi.dev/reference/services/), [errors](https://app-js-bundle.silarhi.dev/reference/errors/)
- [Upgrading to 1.x](https://app-js-bundle.silarhi.dev/upgrading/1-x/)

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Release notes are in [CHANGELOG.md](CHANGELOG.md).

## License

Released under the [MIT License](LICENSE).
