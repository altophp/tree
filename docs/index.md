# ALTO Tree

ALTO Tree holds a hierarchy of files and folders as objects: build it from a
list of paths, a folder, a Git repository, or text, then print it, walk it,
cut and merge it, or compare two versions.

```php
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

- [Installation](installation.md): requirements, install, verify.
- [Getting started](getting-started.md): build a tree, print it, and compare
  it with another.
- [Build trees](building.md): trees from paths, a folder, Git, or your own
  source.
- [Parse trees](parsing.md): read a printed tree back into objects.
- [Print trees](printing.md): filters, sorting, and file details.
- [Visit nodes](traversal.md): visit every node with a visitor.
- [Edit trees](editing.md): split, merge, append, and flatten trees.
- [Compare trees](comparing.md): added, removed, and unchanged paths.
