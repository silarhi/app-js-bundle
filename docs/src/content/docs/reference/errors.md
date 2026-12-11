---
title: Errors
description: The errors the App JS Bundle reports when the container builds, when a dump runs and when a template renders.
sidebar:
    order: 6
---

The bundle throws the exceptions of the SPL, with a message naming the class, the method or the path at fault.

## When the container builds

An `InvalidArgumentException`, also thrown by `EnumDumper::fromDirectories()` and `ConstantsDumper::fromDirectories()`
for the cases they cover:

| Error                                                                                                     | Fix                                                       |
| --------------------------------------------------------------------------------------------------------- | --------------------------------------------------------- |
| Two enums are both dumped as the same module                                                              | Give one a `name`                                         |
| Two classes both dump their constants as the same module                                                  | Give one a `name`                                         |
| Two form types are both exposed as the same interface                                                     | Give one a `name`                                         |
| An `#[EnumToJs]` method does not exist, is not public, is static or takes a required parameter            | Fix `methods`, or the method                              |
| `#[EnumToJs]` marks a class that is not an enum                                                           | Use `#[ConstantsToJs]` for its constants                  |
| `#[ConstantsToJs]` marks something that is not a class                                                    | Remove it                                                 |
| The `variants` of `#[FormToJs]` is not a `FormVariantProviderInterface`                                   | Implement the interface                                   |
| An option of `options` or `matrix` has no name, a matrix entry is no non-empty list, an option is in both | Fix the attribute                                         |
| The matrix gives more than 64 builds                                                                      | Give the combinations that matter with a variant provider |
| An `optional` path is empty                                                                               | Remove it                                                 |

## When a dump runs

| Exception                  | Error                                                                                                                               |
| -------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `InvalidArgumentException` | A constant, or the result of an enum method, has no JavaScript literal: an object other than an enum case or a translatable message |
| `LogicException`           | An enum method's export is already taken (`ACTIVE_NAME`, the module name, the type of the values)                                   |
| `LogicException`           | A form cannot be built with the options or the data of a variant: the message names the variant                                     |
| `LogicException`           | Two variants render a field as different kinds of nodes (a field in one, a collection in another)                                   |
| `LogicException`           | An `optional` path matches no field of any build                                                                                    |
| `LogicException`           | A variant provider gives no variant                                                                                                 |

A form whose `PRE_SET_DATA` listeners may add fields is a warning, not an error: it fails only with `--strict`.

## When a template renders

`load_page()` throws a `LogicException` for a translatable message param without translator: install
`symfony/translation`.
