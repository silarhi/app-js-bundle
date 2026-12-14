---
paths:
    - 'src/Enum/**'
    - 'src/Constants/**'
    - 'src/Finder/**'
    - 'src/Attribute/EnumToJs.php'
    - 'src/Attribute/ConstantsToJs.php'
    - 'src/DependencyInjection/EnumToJsPass.php'
    - 'src/DependencyInjection/ConstantsToJsPass.php'
    - 'src/Command/DumpEnumsCommand.php'
    - 'src/Command/DumpConstantsCommand.php'
    - 'tests/Enum/**'
    - 'tests/Constants/**'
    - 'tests/DependencyInjection/EnumToJsPassTest.php'
    - 'tests/DependencyInjection/ConstantsToJsPassTest.php'
    - 'tests/Fixtures/Enum/**'
    - 'tests/Fixtures/Constants/**'
---

# Enums and constants

- **Enums and constants are found through autoconfiguration.** `loadExtension()` registers `#[EnumToJs]` and
  `#[ConstantsToJs]` for autoconfiguration, which tags the definitions of the application's resources
  (`silarhi_app_js.enum`, `silarhi_app_js.constants`). Symfony marks enums `container.excluded`, so the passes read
  `getDefinitions()`, not `findTaggedServiceIds()`. Symfony 6.4 to 7.2 registers no enum: `enums.paths` (and
  `constants.paths` for classes no resource loads) are scanned by the passes, which add a `DirectoryResource` per
  directory so a new file rebuilds the container. The dumpers' `$enums` / `$classes` / `$methods` arguments are
  `AbstractArgument`s the passes replace.
