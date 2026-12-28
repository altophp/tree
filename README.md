<h1 align="center">
  <a href="https://altophp.com/tree">
    <img src=".github/alto-tree.svg" alt="ALTO Tree">
  </a>
</h1>

Build, parse, traverse, print, edit, and compare filesystem trees in PHP.

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/PHP-8.2%2B-00B7FF?logoColor=00B7FF&amp;labelColor=050608">
  <img alt="CI" src="https://img.shields.io/github/actions/workflow/status/altophp/tree/CI.yml?branch=main&amp;label=Tests&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://packagist.org/packages/alto/tree"><img alt="Packagist" src="https://img.shields.io/packagist/v/alto/tree?label=Packagist&amp;labelColor=050608&amp;color=00B7FF"></a>
  <img alt="License" src="https://img.shields.io/github/license/altophp/tree?label=License&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://github.com/sponsors/smnandre"><img alt="GitHub Sponsors" src="https://img.shields.io/github/sponsors/smnandre?logo=githubsponsors&amp;logoColor=00B7FF&amp;label=%20Sponsor&amp;labelColor=050608&amp;color=00B7FF"></a>
</p>

ALTO Tree holds a hierarchy of files and folders as objects: build it from a
list of paths, a folder, a Git repository, or text, then print it, walk it,
cut and merge it, or compare two versions.

## Installation

```bash
composer require alto/tree
```

ALTO Tree requires PHP 8.2 or later with the `mbstring` extension, and no
other Composer package.

## Quick Start

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/tests/AppTest.php',
], 'project');

echo (new TreePrinter())->print($tree);
```

```text
├── src
│   └── App.php
└── tests
    └── AppTest.php
```

## Documentation

- [Installation](docs/installation.md)
- [Getting started](docs/getting-started.md)
- [Build a tree](docs/building.md): paths, folders, Git, your own source
- [Parse a tree](docs/parsing.md)
- [Print a tree](docs/printing.md)
- [Visit a tree](docs/traversal.md)
- [Split and merge](docs/editing.md): split, merge, append, flatten
- [Compare trees](docs/comparing.md)

## Contributing

Contributions of all kinds are welcome. Visit the
[project on GitHub](https://github.com/altophp/tree) to
[report a bug](https://github.com/altophp/tree/issues/new),
[suggest a feature](https://github.com/altophp/tree/issues/new), or
[open a pull request](https://github.com/altophp/tree/pulls).

Before submitting code, run:

```bash
# Runs PHP CS Fixer, PHPStan, and PHPUnit
composer qa
```

Changes to public behavior should include tests and documentation.

## Support

ALTO Tree is open source and independently maintained by
[Simon André](https://smnandre.dev). If it is useful to your work, you can
support its continued development through
[GitHub Sponsors](https://github.com/sponsors/smnandre).

Sharing the package or
[starring it on GitHub](https://github.com/altophp/tree) also helps.

## License

ALTO Tree is released by [ALTO PHP](https://altophp.com) under the
[MIT License](LICENSE).
