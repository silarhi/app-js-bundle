---
paths:
    - 'src/Writer/**'
    - 'src/Enum/EnumDumper.php'
    - 'src/Constants/ConstantsDumper.php'
    - 'src/Form/Shape/FormShapeRenderer.php'
    - 'tests/Writer/**'
    - 'tests/Enum/EnumDumperTest.php'
    - 'tests/Constants/ConstantsDumperTest.php'
    - 'tests/Form/Shape/FormShapeRendererTest.php'
---

# Writer output

- **The output matches Biome.** `EnumDumper`, `Literal` and `FormShapeRenderer` write what Biome writes (120 columns,
  single quotes, no semicolons, a long declaration broken after `=`), so a Biome hook on the dumped files never makes
  `--check` fail. Floats use the shortest JSON notation, `INF` / `NAN` are `Infinity` / `NaN`.
- **An output directory belongs to its dump.** `GeneratedFilesWriter` writes only the files that changed and removes
  the files of its extension (`ts`, `js`, `d.ts`) the dump no longer returns; `getChanges()` is `--check`, `getDiff()`
  (through `LineDiff`) the `-v` diff, written raw since a type argument looks like a console tag.

## Common Patterns

- **A new JavaScript value**: `Writer\Literal::render()`, used by the constants and the enum methods.
