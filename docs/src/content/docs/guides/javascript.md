---
title: JavaScript instead of TypeScript
description: Dump the enums and constants as JavaScript modules, and the form shapes as declarations a JavaScript page reads through JSDoc.
sidebar:
    order: 7
---

Each dump has a `format` option, `ts` by default. With `format: js`:

```yaml
# config/packages/silarhi_app_js.yaml
silarhi_app_js:
    enums:
        format: js
    constants:
        format: js
    forms:
        format: js
```

- the enums and the constants are `.js` modules, with the same code. The type of an enum's values is a JSDoc
  `@typedef`:

    ```js
    /** @typedef {(typeof LeaseStatus)[keyof typeof LeaseStatus]} LeaseStatusValue */
    ```

- the form shapes are `.d.ts` declarations: a shape is a type only. A JavaScript page reads it through JSDoc, and
  `checkJs` checks the paths:

    ```js
    /** @type {import('@silarhi/app-js/form').FormView<import('@/js/forms/PartyForm').PartyForm>} */
    const form = formView(container.querySelector('form'))
    ```

Changing the format of a dump removes the files of the other one from its output directory on the next dump, since
that directory belongs to the command: commit the change with the new files.
