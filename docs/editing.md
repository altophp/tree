# Split, merge, and flatten trees

Tree operations return new trees: the trees you pass stay as they were.

## Extract a subtree

`split()` returns the node at a path, with everything below it:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths([
    'project/src/Controller/HomeController.php',
    'project/src/App.php',
    'project/tests/AppTest.php',
], 'project');

$src = $tree->split('src');

echo $src->path, "\n";
echo (new TreePrinter())->print($src);
```

```text
project/src
├── Controller
│   └── HomeController.php
└── App.php
```

The path is relative to the node, with or without the root's name in front:
`src` and `project/src` give the same subtree. `split()` returns `null` when
the path does not exist.

## Merge two trees

`merge()` combines the folders of two trees, at every level:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$code = TreeBuilder::fromPaths(['project/src/App.php'], 'project');
$tests = TreeBuilder::fromPaths(['project/tests/AppTest.php'], 'project');

echo (new TreePrinter())->print($code->merge($tests));
```

```text
├── src
│   └── App.php
└── tests
    └── AppTest.php
```

When both trees hold the same file, the merge keeps the node of the tree you
call `merge()` on.

## Append a tree

`append()` adds a copy of a tree as a child, under its own name or the name
you give:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$project = TreeBuilder::fromPaths(['project/src/App.php'], 'project');
$docs = TreeBuilder::fromPaths(['docs/index.md'], 'docs');

echo (new TreePrinter())->print($project->append($docs, 'documentation'));
```

```text
├── src
│   └── App.php
└── documentation
    └── index.md
```

## Flatten and rebuild

`TreeFlattener::flatten()` lists every path of a tree, the root first, in
traversal order. `buildTree()` turns such a list back into a tree:

```php
use Alto\Tree\Traverser\TreeFlattener;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths(['project/src/App.php', 'project/README.md'], 'project');

$paths = TreeFlattener::flatten($tree);
echo implode("\n", $paths), "\n";

$rebuilt = TreeFlattener::buildTree($paths, 'project');
echo $rebuilt->children['src']->children['App.php']->path, "\n";
```

```text
project
project/src
project/src/App.php
project/README.md
project/src/App.php
```

Pass the root to `buildTree()`: without it, the builder guesses the root from
the paths.
