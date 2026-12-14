---
paths:
    - 'src/Form/**'
    - 'src/Attribute/FormToJs.php'
    - 'src/DependencyInjection/FormToJsPass.php'
    - 'src/Command/DumpFormsCommand.php'
    - 'tests/Form/**'
    - 'tests/DependencyInjection/FormToJsPassTest.php'
    - 'tests/Fixtures/Form/**'
    - 'tests/Fixtures/Dumper/**'
    - 'tests/Fixtures/Invalid/*Type.php'
---

# Form shapes

- **Form types are found by their `form.type` tag.** `FormToJsPass` reads `#[FormToJs]` on each, names the interface
  (`<Type minus "Type">Form`), validates `options` / `matrix` (`MatrixFormVariantProvider::validate()`) and `optional`,
  registers a variant provider outside the application's resources on the fly (autowired), wraps it in a
  `MatrixFormVariantProvider` when the attribute has options or a matrix, and passes them as a service locator. Without
  FrameworkBundle's form integration (`form.factory`, `form.registry`), it removes the dumper and `app-js:dump-forms`.
- **A form is built once per variant, and the shapes merged.** `FormShapeDumper` uses its own form factory (the
  registry's extensions + `EntityWithoutChoicesTypeExtension`), so the application's entity fields keep their choices
  while the dump never queries the database. Without data, a build gets the form's empty data, computed from the
  resolved options on a bare `FormType` of the same `data_class` (neither `buildForm()` nor `PRE_SET_DATA` runs), and
  only an object counts; a failing `empty_data` is a `-v` notice. CSRF is turned off. A field missing from a build
  becomes optional; two builds giving different node kinds fail. `PRE_SET_DATA` listeners outside `Symfony\` with no
  data build are a warning (`dynamic: false` silences it, `--strict` fails on it). An embedded type dumped too, with an
  equal shape, becomes a reference to its interface.
