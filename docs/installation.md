# Installation

ALTO Tree needs PHP 8.2 or later with the `mbstring` extension, and no other
Composer package.

## Requirements

- PHP 8.2 or later.
- `ext-mbstring`: measures indentation when [Parse a tree](parsing.md) text.
- The `git` command, optional: builds a tree from a repository; the other
  features run on PHP alone.

## Install the package

```bash
composer require alto/tree
```

## Verify

```bash
composer show alto/tree
```

Then build a one-file tree:

```php
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths(['project/src/App.php'], 'project');

echo $tree->children['src']->children['App.php']->path;
```

```text
project/src/App.php
```

When this works, continue with [Getting started](getting-started.md).
