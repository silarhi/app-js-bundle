---
paths:
    - 'docs/**'
    - 'README.md'
    - 'CHANGELOG.md'
---

# Documentation

**Document a change in `docs/`, never by growing the README.** The site (app-js-bundle.silarhi.dev) holds the guides
and the reference: configuration (`reference/configuration.mdx`, YAML and PHP tabs), attributes, commands, Twig,
services and classes, errors. `README.md` stays a landing page: touch its features list or quick start only when they
change. Follow the docs-kit writing guide (`~/Sites/silarhi/docs-kit/site/src/content/docs/theme/writing.md`), and
check that `cd docs && pnpm build` passes (it validates every internal link).

For a public API change, also update this file (Repository Structure, Architecture Notes, Domain Exceptions), the
PHPDoc blocks, and `CHANGELOG.md`: an entry under the next release, never a bare `[Unreleased]` section
(`## [X.Y.Z] - Unreleased`, the next major for a BC break, with its `[X.Y.Z]: …/compare/vA.B.C...vX.Y.Z` link
line), in [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) sections. Skip dependency bumps, CI and tooling
changes.

Architecture Notes and Domain Exceptions now partly live in `.claude/rules/` (see the Topic Rules table of `CLAUDE.md`).
