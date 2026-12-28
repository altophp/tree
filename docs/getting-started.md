# Getting started

This tour builds the tree of a small project, prints it, and compares it with
the next version of the project.

## Build and print

Save this script as `tree.php` next to `vendor/`, then run `php tree.php`:

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$before = TreeBuilder::fromPaths([
    'project/src/Controller/HomeController.php',
    'project/src/Entity/User.php',
    'project/README.md',
], 'project');

echo (new TreePrinter())->print($before);
```

```text
├── src
│   ├── Controller
│   │   └── HomeController.php
│   └── Entity
│       └── User.php
└── README.md
```

The second argument names the root. The printer leaves it out and starts with
its children.

## Read a node

The root is a `Tree`, and every entry below it a `TreeNode`, with its
children keyed by name:

```php
// Continued from the previous snippet.

$controller = $before->children['src']->children['Controller'];

echo $controller->path, "\n";
echo $controller->name, "\n";
var_dump($controller->isDir);
```

```text
project/src/Controller
Controller
bool(true)
```

## Compare two versions

```php
// Continued from the previous snippet.

use Alto\Tree\Diff\DiffPrinter;
use Alto\Tree\Diff\TreeDiff;

$after = TreeBuilder::fromPaths([
    'project/src/Controller/HomeController.php',
    'project/src/Entity/User.php',
    'project/tests/HomeControllerTest.php',
], 'project');

echo (new DiffPrinter())->print(TreeDiff::compare($before, $after));
```

```text
- project/README.md
+ project/tests
+ project/tests/HomeControllerTest.php
```

[Build a tree](building.md) reads a tree from a folder or a Git repository
instead of a list.
