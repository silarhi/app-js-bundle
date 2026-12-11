---
title: Installation
description: Install the App JS Bundle in a Symfony application, dump a first enum, or build the dumpers without the bundle.
sidebar:
    order: 1
---

## Requirements

- PHP 8.2+
- Symfony 6.4, 7.x or 8.x: `symfony/console`, `symfony/filesystem`, `symfony/finder`, `symfony/http-foundation` and
  `symfony/string`, which the package installs
- `symfony/framework-bundle` to register the bundle: the package does not install it, and the dumpers and the commands
  work without it, see [without the bundle](#without-the-bundle)
- Optional: `twig/twig` 3.8+ for [`load_page()`](/guides/pages/), `symfony/form` for the
  [form shapes](/guides/form-shapes/) and [form errors](/guides/form-errors/), `symfony/translation` to pass a
  translatable message to `load_page()`
- [`@silarhi/app-js`](https://github.com/silarhi/app-js) in your assets: its `data-page` listener reads the attributes
  of `load_page()`, and `formView()` the dumped form shapes

## Installation

```bash
composer require silarhi/app-js-bundle
```

Symfony Flex registers the bundle. Without Flex, enable it:

```php
// config/bundles.php
return [
    // ...
    Silarhi\AppJsBundle\SilarhiAppJsBundle::class => ['all' => true],
];
```

The bundle needs no configuration: the dumped files go to `assets/js/enums`, `assets/js/constants` and
`assets/js/forms` as TypeScript. The [configuration reference](/reference/configuration/) lists the options, and
[JavaScript instead of TypeScript](/guides/javascript/) the `format` option.

On Symfony 6.4 to 7.2, list the directories of your enums in `enums.paths`: those versions register no enum in the
container (see [finding the enums](/guides/enums/#finding-the-enums)).

## A first dump

Mark an enum with `#[EnumToJs]`:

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

Dump it, with the constants and the form shapes:

```bash
php bin/console app-js:dump
```

`assets/js/enums/LeaseStatus.ts` holds its cases. A template passes the status of a lease to its page module:

```twig
{# templates/lease/show.html.twig #}
<div {{ load_page('lease', {status: lease.status}) }}>
    {# ... #}
</div>
```

and the page compares it with a case, without repeating `'active'`:

```ts
// assets/js/pages/lease.ts
import { definePage } from '@silarhi/app-js'
import LeaseStatus from '@/js/enums/LeaseStatus'

export default definePage(({ container, status }) => {
    container.classList.toggle('lease-active', status === LeaseStatus.Active)
})
```

Then read the guides: [load page modules](/guides/pages/), [dump enums](/guides/enums/) and
[constants](/guides/constants/), [type form paths](/guides/form-shapes/), and
[check the dumps in CI](/guides/continuous-integration/).

## Without the bundle

The bundle class is optional: an application without the framework, `symfony/dependency-injection` or
`symfony/http-kernel` builds the dumpers and the commands by hand. `fromDirectories()` finds the enums and the classes
marked `#[EnumToJs]` and `#[ConstantsToJs]` the way the bundle does, from directories and their namespace prefix:

```php
// bin/console
use Silarhi\AppJsBundle\Command\DumpCommand;
use Silarhi\AppJsBundle\Command\DumpConstantsCommand;
use Silarhi\AppJsBundle\Command\DumpEnumsCommand;
use Silarhi\AppJsBundle\Constants\ConstantsDumper;
use Silarhi\AppJsBundle\Enum\EnumDumper;
use Silarhi\AppJsBundle\Twig\AppJsExtension;
use Silarhi\AppJsBundle\Writer\Format;
use Silarhi\AppJsBundle\Writer\GeneratedFilesWriter;

// ...
$writer = new GeneratedFilesWriter();
$enumDumper = EnumDumper::fromDirectories([__DIR__ . '/src/Enum' => 'App\\Enum'], Format::JavaScript);
$constantsDumper = ConstantsDumper::fromDirectories([__DIR__ . '/src/Model' => 'App\\Model'], Format::JavaScript);

$application->addCommands([
    new DumpEnumsCommand($enumDumper, $writer, __DIR__ . '/assets/js/enums'),
    new DumpConstantsCommand($constantsDumper, $writer, __DIR__ . '/assets/js/constants'),
    new DumpCommand(), // app-js:dump runs the dumps registered in the same application
]);

$twig->addExtension(new AppJsExtension($translator)); // load_page(), the translator is optional
```

`$application` is your `Symfony\Component\Console\Application`, `$twig` your `Twig\Environment` and `$translator` a
`Symfony\Contracts\Translation\TranslatorInterface`, or `null`.

`fromDirectories()` loads every file of the directories, and throws the errors the bundle reports when the container
builds: two modules with the same name, an `#[EnumToJs]` method that is not public, is static or takes a required
parameter (see [errors](/reference/errors/)).

The form shapes stay with the bundle: their dumper needs the form registry of the container, and finds the form types
through their service tags. `FormViolations` and `FormViolationsResponse` need no container: see
[form errors](/guides/form-errors/).
