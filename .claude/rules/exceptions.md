---
paths:
    - 'src/Exception/**'
    - 'tests/Exception/**'
    - 'docs/src/content/docs/reference/errors.md'
---

# Domain Exceptions

Every exception the bundle throws implements `Exception\AppJsExceptionInterface` (extends `Throwable`), so an
application catches them all with one type. Never throw a bare SPL exception from `src/`: throw one of these, or add a
class. Each one extends the SPL exception thrown in its place before 1.1, with the same message, so the `catch` blocks
written against 1.0 still catch it; a new throw site keeps the parent of the class it uses. Exceptions of Symfony or
of the application's code (a form factory, an enum method) are wrapped only where they were before.

| Exception                    | Extends                    | Thrown when                                                                                                                                                                                                                                            |
| ---------------------------- | -------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `DuplicateNameException`     | `InvalidArgumentException` | Container build or `fromDirectories()`: two enums, two classes of constants or two form types with the same module or interface name (`EnumCollector`, `ConstantsCollector`, `FormToJsPass`)                                                           |
| `InvalidAttributeException`  | `InvalidArgumentException` | Container build or `fromDirectories()`: an `#[EnumToJs]` method the dump cannot call, an attribute on the wrong kind of class, invalid `#[FormToJs]` options, matrix (> 64 builds, `MatrixFormVariantProvider::validate()`), variants or optional path |
| `UnsupportedValueException`  | `InvalidArgumentException` | Dump: a value without JavaScript literal (`Literal::render()`), wrapped with the constant or the enum method at fault                                                                                                                                  |
| `DuplicateExportException`   | `LogicException`           | Dump: an enum method export already taken by the module, its value type or another method                                                                                                                                                              |
| `FormBuildException`         | `LogicException`           | Dump: a form type without variant, variants from no `FormVariantProviderInterface`, a form the factory cannot build with a variant (wraps the factory's exception)                                                                                     |
| `FormShapeException`         | `LogicException`           | Dump: variants that disagree on the kind of a node, an optional path in no build (`ShapeNode::merge()` / `withOptional()`, wrapped by `FormShapeDumper`)                                                                                               |
| `MissingDependencyException` | `LogicException`           | `load_page()`: a translatable param without translator; `app-js:dump` without its console application                                                                                                                                                  |

The docs list them in `docs/src/content/docs/reference/errors.md`, and `tests/Exception/ExceptionsTest.php` their
parents: keep the three in sync.
