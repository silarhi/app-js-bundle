---
title: Errors
description: The errors the App JS Bundle reports when the container builds, when a dump runs and when a template renders.
sidebar:
    order: 6
---

Every exception the bundle throws implements `Silarhi\AppJsBundle\Exception\AppJsExceptionInterface`: catch it to
catch them all. Its message names the class, the method or the path at fault.

:::note[Added in 1.1]
Before 1.1, the bundle threw the SPL exceptions themselves. Each class below extends the one thrown in its place, so a
`catch (\InvalidArgumentException)` or `catch (\LogicException)` block still catches it.
:::

| Exception                    | Extends                    | Thrown when                                                                                    |
| ---------------------------- | -------------------------- | ---------------------------------------------------------------------------------------------- |
| `DuplicateNameException`     | `InvalidArgumentException` | Two enums, two classes of constants or two form types are dumped under the same name           |
| `InvalidAttributeException`  | `InvalidArgumentException` | An `#[EnumToJs]`, `#[ConstantsToJs]` or `#[FormToJs]` attribute the dump cannot follow         |
| `UnsupportedValueException`  | `InvalidArgumentException` | A constant, or the result of an enum method, has no JavaScript literal                         |
| `DuplicateExportException`   | `LogicException`           | The export of an enum method is already taken                                                  |
| `FormBuildException`         | `LogicException`           | A form type has no variant, or cannot be built with the options or the data of a variant       |
| `FormShapeException`         | `LogicException`           | Two variants render a node as different kinds, or an `optional` path matches no field          |
| `MissingDependencyException` | `LogicException`           | `load_page()` has no translator for a translatable param, `app-js:dump` no console application |

The classes live under `Silarhi\AppJsBundle\Exception\`.

## When the container builds

`EnumDumper::fromDirectories()` and `ConstantsDumper::fromDirectories()` throw the same exceptions for the cases they
cover.

| Exception                   | Error                                                                                                     | Fix                                                       |
| --------------------------- | --------------------------------------------------------------------------------------------------------- | --------------------------------------------------------- |
| `DuplicateNameException`    | Two enums are both dumped as the same module                                                              | Give one a `name`                                         |
| `DuplicateNameException`    | Two classes both dump their constants as the same module                                                  | Give one a `name`                                         |
| `DuplicateNameException`    | Two form types are both exposed as the same interface                                                     | Give one a `name`                                         |
| `InvalidAttributeException` | An `#[EnumToJs]` method does not exist, is not public, is static or takes a required parameter            | Fix `methods`, or the method                              |
| `InvalidAttributeException` | `#[EnumToJs]` marks a class that is not an enum                                                           | Use `#[ConstantsToJs]` for its constants                  |
| `InvalidAttributeException` | `#[ConstantsToJs]` marks something that is not a class                                                    | Remove it                                                 |
| `InvalidAttributeException` | The `variants` of `#[FormToJs]` is not a `FormVariantProviderInterface`                                   | Implement the interface                                   |
| `InvalidAttributeException` | An option of `options` or `matrix` has no name, a matrix entry is no non-empty list, an option is in both | Fix the attribute                                         |
| `InvalidAttributeException` | The matrix gives more than 64 builds                                                                      | Give the combinations that matter with a variant provider |
| `InvalidAttributeException` | An `optional` path is empty                                                                               | Remove it                                                 |

## When a dump runs

| Exception                   | Error                                                                                                                               |
| --------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `UnsupportedValueException` | A constant, or the result of an enum method, has no JavaScript literal: an object other than an enum case or a translatable message |
| `DuplicateExportException`  | An enum method's export is already taken (`ACTIVE_NAME`, the module name, the type of the values)                                   |
| `FormBuildException`        | A form cannot be built with the options or the data of a variant: the message names the variant                                     |
| `FormBuildException`        | A variant provider gives no variant                                                                                                 |
| `FormShapeException`        | Two variants render a field as different kinds of nodes (a field in one, a collection in another)                                   |
| `FormShapeException`        | An `optional` path matches no field of any build                                                                                    |

A form whose `PRE_SET_DATA` listeners may add fields is a warning, not an error: it fails only with `--strict`.

`app-js:dump` throws a `MissingDependencyException` when it runs outside a console application: register it in one,
with the dump commands it runs.

## When a template renders

`load_page()` throws a `MissingDependencyException` for a translatable message param without translator: install
`symfony/translation`.
