---
paths:
    - '.github/**'
    - '.laminas-ci.json'
    - '.husky/**'
    - 'phpstan.neon'
    - 'package.json'
    - 'pnpm-workspace.yaml'
    - 'docs/package.json'
    - 'docs/pnpm-workspace.yaml'
---

# CI/CD

- **Laminas CI Matrix Action** (`.github/workflows/continuous-integration.yml`, the same file in every SILARHI
  package): PHPUnit on every PHP of the `composer.json` range with the lowest and the latest dependencies, PHPStan,
  PHP CS Fixer. It runs on pull requests and pushes to `main` / `*.x`, not on tags.
- `.laminas-ci.json`: `pcov`; no PHPUnit on 8.6 (no pcov there yet), its platform requirements ignored; additional
  checks on the lowest PHP with the latest dependencies: "Composer validate & normalize", "PHPUnit without the bundle
  dependencies" (removes `symfony/framework-bundle`, `symfony/twig-bundle`, `symfony/config`,
  `symfony/dependency-injection`, `symfony/http-kernel`, checks they are gone, runs the `unit` suite without the
  `bundle` group), and "PHPStan on the latest PHP" pinned to 8.5. Ignore a PHPStan error inline with
  `@phpstan-ignore`, or in `phpstan.neon` with `reportUnmatched: false` when only one of the two runs reports it.
- The `CI passed` job is the only required check of the `main` ruleset; coverage goes to the `badges` branch through
  `silarhi/.github`'s `coverage-report.yml`.
- `.github/workflows/docs.yml`: the reusable `silarhi/docs-kit` workflow builds `docs/` on pull requests touching it
  or `CHANGELOG.md`, and deploys it to GitHub Pages from `main`.
- pnpm is the package manager (root for the Git hooks, `docs/` for the site, each with its own lockfile and
  `pnpm-workspace.yaml`): `packageManager` pins its version, `allowBuilds` lists the dependencies allowed to run
  install scripts.
