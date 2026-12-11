---
title: Loading page modules
description: Render the data-page attributes of @silarhi/app-js with load_page(), and pass forms, dates, enums and translatable messages as params.
sidebar:
    order: 1
---

`load_page()` renders the `data-page` and `data-page-params` attributes that the `data-page` listener of
[`@silarhi/app-js`](https://github.com/silarhi/app-js) reads to load the page modules. It needs `twig/twig`.

```twig
{# templates/party/show.html.twig #}
<div {{ load_page('party', {id: party.id}) }}></div>
<div {{ load_page(['party', 'address']) }}></div>
```

renders:

```html
<div data-page='["party"]' data-page-params='{"id":42}'></div>
<div data-page='["party","address"]' data-page-params="{}"></div>
```

The first argument is a page id, or a list of them. The params are a map: without params, or with an empty map,
`data-page-params` is `{}`.

## Params

The params are JSON, with the values JSON cannot encode on its own turned into what a page reads:

```twig
{# templates/party/edit.html.twig #}
<div {{ load_page('party', {form: form, startsAt: party.startsAt, status: party.status, title: t('party.title')}) }}>
    {{ form(form) }}
</div>
```

- a form view is its id, for `formView(form)`;
- a date is in ISO 8601 (`2026-11-26T10:30:00+01:00`);
- an enum case is its value, or its name for a unit enum;
- a translatable message (`t('party.title')`) is translated in the current locale.

The same goes at any depth: a list of dates, a map of enum cases. Any other value is encoded as JSON is.

The page module reads them next to `app` and `container`:

```ts
// assets/js/pages/party.ts
import { definePage } from '@silarhi/app-js'
import { formView } from '@silarhi/app-js/form'

export default definePage(({ form, startsAt, status, title }) => {
    const view = formView(form)
    // ...
})
```

A translatable message needs the translator: without `symfony/translation`, `load_page()` throws a
`MissingDependencyException`. Pass a translation key as a string instead when the page translates it itself.

The [Twig reference](/reference/twig/) lists the conversions.
