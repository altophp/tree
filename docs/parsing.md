# Parse a printed tree

A tree printed in a README, an issue, or the output of the `tree` command is
text. `TreeParser` reads it back into a `Tree`:

```php
use Alto\Tree\Parser\TreeParser;

$tree = (new TreeParser())->parse(<<<'TREE'
project
├── src
│   └── App.php
└── tests
    └── AppTest.php
TREE);

echo $tree->children['src']->children['App.php']->path;
```

```text
project/src/App.php
```

The first line is the root. Each line after it is a node, placed under the
closest line above it with less indentation. Empty lines are skipped.

## Formats

The parser reads three formats, with the same result:

- box-drawing branches, as above, four characters per level;
- lists with `-` or `*` markers, two spaces per level;
- plain indentation, two or four spaces per level. The first indented line
  sets the width.

```php
use Alto\Tree\Parser\TreeParser;
use Alto\Tree\Printer\TreePrinter;

$tree = (new TreeParser())->parse(<<<'TREE'
project
- src
  - Controller
    - HomeController.php
- README.md
TREE);

echo (new TreePrinter())->print($tree);
```

```text
├── src
│   └── Controller
│       └── HomeController.php
└── README.md
```

## Files and folders

Text carries no type, so the parser decides from the name: a name with a dot
is a file, any other name a folder. `Makefile` becomes a folder, and
`alto.tree` a file. When names mislead, build the tree from
[your own source](building.md#from-your-own-source).
