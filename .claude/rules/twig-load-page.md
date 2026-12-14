---
paths:
    - 'src/Twig/**'
    - 'tests/Twig/**'
    - 'tests/Fixtures/templates/**'
    - 'docs/src/content/docs/reference/twig.md'
    - 'docs/src/content/docs/guides/pages.md'
---

# `load_page()`

- **`load_page()`** JSON-encodes the page ids as a list and the params as an object (`{}` when empty), with slashes and
  Unicode unescaped, then escapes them for an HTML attribute. The translator is optional (`nullOnInvalid`): a
  translatable param without it is a `MissingDependencyException`.

## Common Patterns

- **A new `load_page()` conversion**: a `match` arm in `AppJsExtension::normalizeParam()`, the table of
  `docs/src/content/docs/reference/twig.md`.
