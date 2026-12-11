---
title: Services and classes
description: The services the App JS Bundle registers, the classes to build by hand without it, and the interface to give form variants.
sidebar:
    order: 5
---

## Services

Every service is private.

| Service ID                              | Class                  | Registered when                                              | Tags              |
| --------------------------------------- | ---------------------- | ------------------------------------------------------------ | ----------------- |
| `silarhi_app_js.writer`                 | `GeneratedFilesWriter` | always                                                       |                   |
| `silarhi_app_js.enum_dumper`            | `EnumDumper`           | always                                                       |                   |
| `silarhi_app_js.constants_dumper`       | `ConstantsDumper`      | always                                                       |                   |
| `silarhi_app_js.command.dump`           | `DumpCommand`          | always                                                       | `console.command` |
| `silarhi_app_js.command.dump_enums`     | `DumpEnumsCommand`     | always                                                       | `console.command` |
| `silarhi_app_js.command.dump_constants` | `DumpConstantsCommand` | always                                                       | `console.command` |
| `silarhi_app_js.twig_extension`         | `AppJsExtension`       | `twig/twig` is installed                                     | `twig.extension`  |
| `silarhi_app_js.form_shape_dumper`      | `FormShapeDumper`      | `symfony/form` is installed and the form integration enabled |                   |
| `silarhi_app_js.command.dump_forms`     | `DumpFormsCommand`     | `symfony/form` is installed and the form integration enabled | `console.command` |

`AppJsExtension` gets the `translator` service when there is one. The dumpers get the enums, the classes and the form
types the compiler passes find: an enum or a class through autoconfiguration (the `silarhi_app_js.enum` and
`silarhi_app_js.constants` tags) or the directories of `paths`, a form type through its `form.type` tag.

### Parameters

| Parameter                        | Value                        |
| -------------------------------- | ---------------------------- |
| `silarhi_app_js.enums.paths`     | the `enums.paths` option     |
| `silarhi_app_js.constants.paths` | the `constants.paths` option |

## Classes

The classes live under `Silarhi\AppJsBundle\`. Those below are public API, to build by hand
[without the bundle](/getting-started/installation/#without-the-bundle) or to use in your code; the others are
`@internal`.

| Class                                       | What it does                                                                                                                             |
| ------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `Enum\EnumDumper`                           | The module of each enum: `getFiles()` (content by relative path), `getExtension()`. `fromDirectories($paths, $format)` scans directories |
| `Constants\ConstantsDumper`                 | The module of each class: `getFiles()`, `getExtension()`, `fromDirectories($paths, $format)`                                             |
| `Writer\GeneratedFilesWriter`               | Keeps a directory equal to what a dumper returns: `write()`, `getChanges()` (for `--check`), `getDiff()` (for `-v`)                      |
| `Writer\Format`                             | The `format` option: `Format::TypeScript` (`ts`), `Format::JavaScript` (`js`)                                                            |
| `Command\DumpCommand`                       | `app-js:dump`: runs the dumps registered in the same console application                                                                 |
| `Command\DumpEnumsCommand`                  | `app-js:dump-enums`: an `EnumDumper`, a `GeneratedFilesWriter` and the output directory                                                  |
| `Command\DumpConstantsCommand`              | `app-js:dump-constants`: a `ConstantsDumper`, a `GeneratedFilesWriter` and the output directory                                          |
| `Twig\AppJsExtension`                       | `load_page()`, with an optional `TranslatorInterface`                                                                                    |
| `Form\FormViolations`                       | `collect($form)`: the errors of a form, `list<array{path: string, message: string}>`                                                     |
| `Http\FormViolationsResponse`               | The errors of a form as a `JsonResponse`, a 422 by default                                                                               |
| `Form\Variant\FormVariantProviderInterface` | The variants of a form type, for `#[FormToJs(variants: …)]`                                                                              |
| `Form\Variant\FormVariant`                  | One build of a form: its `options` and its `data`                                                                                        |
| `Exception\AppJsExceptionInterface`         | Implemented by every exception of the bundle, listed in the [errors reference](/reference/errors/)                                       |

`EnumDumper::fromDirectories()` and `ConstantsDumper::fromDirectories()` take the directories with their namespace
prefix (`[__DIR__ . '/src/Enum' => 'App\\Enum']`) and load every file of them.

## `FormVariantProviderInterface`

```php
namespace Silarhi\AppJsBundle\Form\Variant;

interface FormVariantProviderInterface
{
    /**
     * @return iterable<array-key, FormVariant> the variants, keyed by a name for the error messages
     */
    public function getVariants(): iterable;
}
```

A provider is a service: one outside the service resources of the application is registered, autowired and
autoconfigured, when the container builds. The output of `app-js:dump-forms` must not depend on the machine: build the
data in memory, never read it from a database.

```php
new FormVariant(array $options = [], mixed $data = null)
```

Without data, the form is built with its empty data, when that is an object: give data only when an empty entity does
not render the fields. See [form variants](/guides/form-variants/).
