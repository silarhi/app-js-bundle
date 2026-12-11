---
title: Console commands
description: The options and the output of app-js:dump, app-js:dump-enums, app-js:dump-constants and app-js:dump-forms.
sidebar:
    order: 3
---

Each dump writes the files that changed in its output directory and removes the files with its extension that it no
longer writes. Its `-v` lists the files written or removed.

## `app-js:dump`

Runs every dump: `app-js:dump-enums`, `app-js:dump-constants` and `app-js:dump-forms` (when the form component is
enabled), each one even when another fails. It fails when one of them fails. See
[checking the dumps in CI](/guides/continuous-integration/).

```bash
php bin/console app-js:dump [--check] [--strict]
```

| Option     | Description                                                                                     |
| ---------- | ----------------------------------------------------------------------------------------------- |
| `--check`  | Passed to each dump: fails when a file is out of date, without writing it (`-v` shows the diff) |
| `--strict` | Passed to `app-js:dump-forms`: fails on the warnings of forms whose shape may miss fields       |

## `app-js:dump-enums`

Dumps the enums marked `#[EnumToJs]` as TypeScript or JavaScript modules, to `enums.output_dir`. See
[dumping enums](/guides/enums/).

```bash
php bin/console app-js:dump-enums [--check]
```

| Option    | Description                                                                |
| --------- | -------------------------------------------------------------------------- |
| `--check` | Fails when a file is out of date, without writing it (`-v` shows the diff) |

```text
 [OK] Dumped 3 enum(s), 1 file(s) changed.
```

## `app-js:dump-constants`

Dumps the public constants of the classes marked `#[ConstantsToJs]` as TypeScript or JavaScript modules, to
`constants.output_dir`. See [dumping constants](/guides/constants/).

```bash
php bin/console app-js:dump-constants [--check]
```

| Option    | Description                                                                |
| --------- | -------------------------------------------------------------------------- |
| `--check` | Fails when a file is out of date, without writing it (`-v` shows the diff) |

```text
 [OK] Dumped the constants of 2 class(es), 0 file(s) changed.
```

## `app-js:dump-forms`

Dumps the shapes of the form types marked `#[FormToJs]` as TypeScript interfaces, to `forms.output_dir`. Registered
only with `symfony/form` and the form integration of the framework. See [typing form paths](/guides/form-shapes/).

```bash
php bin/console app-js:dump-forms [--check] [--strict]
```

| Option     | Description                                                                |
| ---------- | -------------------------------------------------------------------------- |
| `--check`  | Fails when a file is out of date, without writing it (`-v` shows the diff) |
| `--strict` | Fails on the warnings of forms whose shape may miss fields                 |

It warns about each form type with `PRE_SET_DATA` listeners and no build with data. With `-v`, it also names the builds
whose empty data failed, built without data.

```text
 [OK] Dumped 4 form shape(s), 1 file(s) changed.
```
