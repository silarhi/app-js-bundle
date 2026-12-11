---
title: Form variants
description: Build a form once per variant, with options, a matrix or a provider, so the fields some builds do not render become optional in its shape.
sidebar:
    order: 5
---

A form whose fields depend on its options or its data is built once per **variant**. A field missing from a variant
becomes optional (`siren?: FormField`), so the page reads it with `form.find()`.

## Without data

A build without data (no variant, or a variant that gives none) gets the form's empty data, as Symfony computes it when
the form is submitted empty: a new instance of its `data_class` by default, or what its own `empty_data` gives (a type
whose class needs constructor arguments sets it). It is computed from the resolved options, so neither `buildForm()`
nor a `PRE_SET_DATA` listener ever runs without data: a type that reads `$options['data']`, or whose listeners add
fields, renders as the page of a new entity and needs no variant for an empty entity. Only an object counts: a type
without `data_class` (`[]`), `required: false` (`null`) or an `empty_data` that fails (reading submitted fields, a class
that cannot be built) keeps the build without data; `-v` tells which failed.

## Options and a matrix

The options every build needs go in `options`, and the values an option takes in `matrix`: the form is built once per
combination, with the options (2 × 2 = 4 builds here):

```php
// src/Form/PartyType.php
namespace App\Form;

use App\Enum\PersonType;
use App\Enum\Profile;
use Silarhi\AppJsBundle\Attribute\FormToJs;
use Symfony\Component\Form\AbstractType;

#[FormToJs(
    options: ['profile' => Profile::Landlord],
    matrix: [
        'person_type' => [PersonType::Company, PersonType::Individual],
        'new' => [false, true],
    ],
)]
final class PartyType extends AbstractType
{
    // ...
}
```

A matrix builds every combination, so it fits options that change the form on their own. A matrix stops at 64 builds:
a larger one fails the container build, as does an option that is both in `options` and in `matrix`.

## A variant provider

Builds that need objects or services, or options that only go together, come from a provider, a service by its class:

```php
// src/Form/LeaseType.php
namespace App\Form;

use App\Form\Variant\LeaseFormVariants;
use Silarhi\AppJsBundle\Attribute\FormToJs;
use Symfony\Component\Form\AbstractType;

#[FormToJs(variants: LeaseFormVariants::class)]
final class LeaseType extends AbstractType
{
    // ...
}
```

```php
// src/Form/Variant/LeaseFormVariants.php
namespace App\Form\Variant;

use App\Entity\Issuer;
use App\Entity\Lease;
use Silarhi\AppJsBundle\Form\Variant\FormVariant;
use Silarhi\AppJsBundle\Form\Variant\FormVariantProviderInterface;

final class LeaseFormVariants implements FormVariantProviderInterface
{
    public function getVariants(): iterable
    {
        yield 'furnished' => new FormVariant(data: (new Lease())->setFurnished(true));
        yield 'unfurnished' => new FormVariant(['issuer' => new Issuer()]); // data: a new Lease, its empty data
    }
}
```

The keys name the variants in the error messages. A provider outside the service resources of the application is
registered, autowired, by the bundle.

With `options` or a `matrix` too, each variant of the provider is built with each combination, its own options winning.

Build the data in memory: the dump must give the same files on every machine, never read it from a database. An entity
field is built without its choices, so the dump runs no query.

## Fields the template does not always render

A field every build has, but the template renders only sometimes (`{% if … %}{{ form_row(form.sharedAccount) }}`, the
others marked rendered with `setRendered`), is made optional by its dot path, so the shape does not promise it:

```php
// src/Form/SubscriptionType.php
namespace App\Form;

use Silarhi\AppJsBundle\Attribute\FormToJs;
use Symfony\Component\Form\AbstractType;

#[FormToJs(optional: ['sharedAccount', 'address.country', 'phones.{index}.fax'])]
final class SubscriptionType extends AbstractType
{
    // ...
}
```

`{index}` stands for the items of a collection. A path that matches no field of any build fails the dump. A field no
build has cannot be made optional: its element and value come from a build, so give a variant that renders it.

## Fields added by listeners

Fields added by a `PRE_SET_DATA` listener only appear with data. `app-js:dump-forms` warns about each form type with
such a listener and no build with data (given, or its empty data); `#[FormToJs(dynamic: false)]` silences it for
listeners that add no field. `--strict` turns these warnings into a failure (see
[checking the dumps in CI](/guides/continuous-integration/)).

```text
 [WARNING] App\Form\LeaseType adds PRE_SET_DATA listeners ("(root)" from App\Form\LeaseType): the fields they add are
           missing. Give a variant with data, or set #[FormToJs(dynamic: false)] if they add none.
```

The listeners of Symfony itself are not counted: they add no field.
