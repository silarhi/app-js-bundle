---
title: Dumping enums
description: Dump the PHP enums marked #[EnumToJs] as TypeScript or JavaScript modules, with the type of their values and the results of their methods.
sidebar:
    order: 2
---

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

```bash
php bin/console app-js:dump-enums
```

writes `assets/js/enums/LeaseStatus.ts`:

```ts
export const DRAFT_NAME = 'Draft'
export const ACTIVE_NAME = 'Active'

const LeaseStatus = Object.freeze({
    Draft: 'draft',
    Active: 'active',
})
export default LeaseStatus

export type LeaseStatusValue = (typeof LeaseStatus)[keyof typeof LeaseStatus]
```

Only the enums marked `#[EnumToJs]` are dumped (`#[EnumToJs(name: 'Status')]` renames the module). Unit enums take
their case names as values. `LeaseStatusValue` is the union of the values (`'draft' | 'active'`); with `format: js`, it
is a JSDoc `@typedef` (see [JavaScript instead of TypeScript](/guides/javascript/)).

The file is formatted as Biome formats it, so a Biome run on the dumped files changes nothing. The output directory
belongs to the command: it removes the `.ts` files of an enum no longer dumped.

## Methods

The results of the methods named in `methods` are dumped too, one map per method, by case value, so the page reads the
label or the color of a value it got:

```php
// src/Enum/LeaseStatus.php
namespace App\Enum;

use Silarhi\AppJsBundle\Attribute\EnumToJs;
use Symfony\Component\Translation\TranslatableMessage;

use function Symfony\Component\Translation\t;

#[EnumToJs(methods: ['label', 'color'])]
enum LeaseStatus: string
{
    // ...

    public function label(): TranslatableMessage
    {
        return t('lease_status.' . $this->value);
    }

    public function color(): string
    {
        return self::Active === $this ? 'success' : 'secondary';
    }
}
```

```ts
export const LABEL = Object.freeze({
    draft: 'lease_status.draft',
    active: 'lease_status.active',
})

export const COLOR = Object.freeze({
    draft: 'secondary',
    active: 'success',
})
```

A method is public, not static, and takes no required parameter; its export is its name in upper snake case. A result
is dumped as a constant is (see [constants](/guides/constants/#values)), and a translatable message as its key, for the
page's translator: the dump never depends on the locale.

A method that does not exist, is not public, is static or takes a required parameter fails the container build. A
method whose export takes the name of another one (`ACTIVE_NAME`, the module name, `LeaseStatusValue`) fails the dump.

## Finding the enums

On Symfony 7.3+, the bundle finds them through autoconfiguration, wherever they live: an enum must be loaded by a
service resource of the application, as the default `App\` resource of `config/services.yaml` loads `src/`, and not
sit under one of its `exclude` paths.

Symfony 6.4 to 7.2 registers no enum in the container: list their directories in `enums.paths` instead, with their
namespace prefix (see [configuration](/reference/configuration/)):

```yaml
# config/packages/silarhi_app_js.yaml
silarhi_app_js:
    enums:
        paths:
            '%kernel.project_dir%/src/Enum': 'App\Enum'
```

A new file in one of these directories rebuilds the container in the `dev` environment.

Two enums with the same module name fail the container build: give one a `name`. A class marked `#[EnumToJs]` that is
not an enum, found through autoconfiguration, fails it too.
