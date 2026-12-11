---
title: Attributes
description: The arguments of #[EnumToJs], #[ConstantsToJs] and #[FormToJs].
sidebar:
    order: 2
---

The attributes live under `Silarhi\AppJsBundle\Attribute\` and target classes.

## `#[EnumToJs]`

Dumps an enum as a module of `app-js:dump-enums` (see [dumping enums](/guides/enums/)). The enums without it are not
dumped.

| Argument  | Type           | Default | Description                                                                                                                                                       |
| --------- | -------------- | ------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `name`    | `?string`      | `null`  | The name of the module and its file, the enum's short name by default                                                                                             |
| `methods` | `list<string>` | `[]`    | The methods to dump the result of, for each case, by case value: public, not static, without required parameter. Exported in upper snake case (`label` → `LABEL`) |

## `#[ConstantsToJs]`

Dumps the public constants of a class as a module of `app-js:dump-constants` (see
[dumping constants](/guides/constants/)). Its private and protected constants stay out, and so do the classes without
it. On an enum, its constants are dumped, not its cases.

| Argument | Type      | Default | Description                                                            |
| -------- | --------- | ------- | ---------------------------------------------------------------------- |
| `name`   | `?string` | `null`  | The name of the module and its file, the class's short name by default |

## `#[FormToJs]`

Dumps the shape of a form type for `formView<Shape>()` of `@silarhi/app-js` (see
[typing form paths](/guides/form-shapes/) and [form variants](/guides/form-variants/)). The form type must be a
service tagged `form.type`, as autoconfiguration tags the form types of the application.

| Argument   | Type                                         | Default | Description                                                                                                                      |
| ---------- | -------------------------------------------- | ------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `name`     | `?string`                                    | `null`  | The name of the interface and its file, `LandlordForm` for `LandlordType` by default                                             |
| `options`  | `array<string, mixed>`                       | `[]`    | The options of every build                                                                                                       |
| `matrix`   | `array<string, list<mixed>>`                 | `[]`    | The values of each option to build the form with, one build per combination, 64 at most                                          |
| `variants` | `class-string<FormVariantProviderInterface>` | `null`  | The service that gives the builds that need data or services                                                                     |
| `dynamic`  | `bool`                                       | `true`  | `false` when the `PRE_SET_DATA` listeners of the form add no field: silences the warning about them                              |
| `optional` | `list<string>`                               | `[]`    | The dot paths of the fields to read as optional (`?:`), rendered or not by the template; `{index}` for the items of a collection |
