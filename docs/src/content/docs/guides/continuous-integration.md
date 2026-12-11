---
title: Checking the dumps in CI
description: Commit the dumped files and fail the CI when one is out of date with app-js:dump --check --strict.
sidebar:
    order: 8
---

Commit the dumped files and check they are up to date:

```bash
php bin/console app-js:dump --check --strict
```

`app-js:dump` runs `app-js:dump-enums`, `app-js:dump-constants` and `app-js:dump-forms` (when the form component is
enabled), each one even when another fails. `--check` goes to each of them: it fails when a file would change, without
writing it, and lists those files; with `-v`, it shows their diff. `--strict` only goes to `app-js:dump-forms`: it fails
on the warnings of the forms (see [fields added by listeners](/guides/form-variants/#fields-added-by-listeners)).

```text
 * LeaseStatus.ts

 [ERROR] 1 enum file(s) out of date in "/app/assets/js/enums": run app-js:dump-enums.
```

The dumped files follow Biome's formatting, so a Biome run on them (a pre-commit hook) does not make `--check` fail.

The dump builds the forms without a database (an entity field is built without its choices): a lint job needs no
database service.

```yaml
# .github/workflows/ci.yml
jobs:
    lint:
        runs-on: ubuntu-latest
        steps:
            # ...
            - run: php bin/console app-js:dump --check --strict
```
