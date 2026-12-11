---
title: Twig
description: The load_page() Twig function and how it encodes its params.
sidebar:
    order: 4
---

`AppJsExtension` is registered when `twig/twig` is installed.

## `load_page()`

```twig
{{ load_page(pageIds, params = null) }}
```

| Argument  | Type                       | Description                          |
| --------- | -------------------------- | ------------------------------------ |
| `pageIds` | `string` or `list<string>` | The page id, or the ids of the pages |
| `params`  | `?array<string, mixed>`    | The params of the pages              |

Renders the `data-page` and `data-page-params` attributes of the `data-page` listener of `@silarhi/app-js`, escaped
for an HTML attribute: `data-page` holds the list of ids as JSON, `data-page-params` the params as a JSON object, `{}`
without params. See [loading page modules](/guides/pages/).

The params are encoded as JSON, at any depth, after these conversions:

| Value                                          | Encoded as                                                                          |
| ---------------------------------------------- | ----------------------------------------------------------------------------------- |
| a `FormView`                                   | its id (`vars.id`), for `formView()`                                                |
| a `DateTimeInterface`                          | ISO 8601, `DateTimeInterface::ATOM` (`2026-11-26T10:30:00+01:00`)                   |
| a backed enum case                             | its value                                                                           |
| a unit enum case                               | its name                                                                            |
| a `TranslatableInterface` (`t('party.title')`) | translated in the current locale; a `MissingDependencyException` without translator |

Slashes and Unicode characters are not escaped in the JSON.
