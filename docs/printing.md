# Print and filter a tree

`TreePrinter::print()` draws a tree with box-drawing branches, one entry per
line, starting with the children of the node you pass. Options filter, sort,
and add file details:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths([
    'project/tests/AppTest.php',
    'project/src/App.php',
    'project/.env',
], 'project');

echo (new TreePrinter())->print($tree, ['show_hidden' => false, 'sort_by' => 'name']);
```

```text
├── src
│   └── App.php
└── tests
    └── AppTest.php
```

Each line ends with `PHP_EOL`.

## Filters

- `show_hidden` (bool, `true`): shows the entries whose name starts with a
  dot.
- `dirs_only` (bool, `false`): shows folders only.
- `files_only` (bool, `false`): keeps files and the folders leading to them.
  Empty folders disappear.
- `pattern` (string, `null`): matches file names with `fnmatch()`. Parent
  folders stay visible even when their names do not match.
- `max_depth` (int, `null`): the deepest level printed, counting the first
  level as 0.

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths([
    'project/src/Controller/HomeController.php',
    'project/src/App.php',
], 'project');

echo (new TreePrinter())->print($tree, ['max_depth' => 1]);
```

```text
└── src
    ├── Controller
    └── App.php
```

To show only PHP files, pass a pattern. The printer keeps the path to
each match.

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths(['project/src/App.php', 'project/docs/guide.md'], 'project');

echo (new TreePrinter())->print($tree, ['pattern' => '*.php']);
```

```text
└── src
    └── App.php
```

## Sorting

Without `sort_by`, entries keep the order they were added in.

- `sort_by` (string, `null`): `name` (without case), `type` (folders first,
  then by name), `size`, or `date`.
- `sort_order` (string, `asc`): `asc`, or `desc` to reverse the order.

`size` and `date` read the metadata of a tree built from a folder with
`with_metadata`; entries without it count as 0.

## File details

With metadata, from [a folder](building.md#from-a-folder) read with
`with_metadata`, three options add details after each name:

- `show_size` (bool, `false`): the size, such as `(7 B)`.
- `show_date` (bool, `false`): the modification time, as `Y-m-d H:i`.
- `show_permissions` (bool, `false`): the permissions, such as `[0644]`.

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromFilesystem('site', ['with_metadata' => true]);

echo (new TreePrinter())->print($tree->children['content']->children['blog'], ['show_size' => true]);
```

```text
└── hello.md (8 B)
```

`colors` (bool, `false`) writes folder names in blue, with ANSI codes, for a
terminal.
