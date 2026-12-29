# CHANGELOG

## [1.0.1] - 2026-12-29

### Security

- Treat the repository path passed to `GitProvider` as a single argument.
  Paths containing spaces or shell metacharacters now work safely.

### Fixed

- Detect two-space and four-space indentation in plain trees from the first
  indented line and use that width at every depth.
- Keep the folders leading to matching files when printing a tree with
  `pattern` or `files_only`. Omit folders with no visible files.

### Changed

- Declare the `mbstring` extension as a Composer requirement.
- Remove the PHP upper bound in Composer. The minimum remains PHP 8.2.

## [1.0.0] - 2026-01-17

- Initial release.

[1.0.1]: https://github.com/altophp/tree/compare/v1.0.0...v1.0.1
