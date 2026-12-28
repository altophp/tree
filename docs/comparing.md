# Compare two trees

`TreeDiff::compare()` sorts the paths of two trees into added, removed, and
unchanged, to review what a change does to a project:

```php
use Alto\Tree\Diff\TreeDiff;
use Alto\Tree\TreeBuilder;

$before = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/README.md',
], 'project');

$after = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/tests/AppTest.php',
], 'project');

$diff = TreeDiff::compare($before, $after);

echo $diff->getSummary(), "\n";
echo implode(', ', array_keys($diff->getAdded())), "\n";
echo implode(', ', array_keys($diff->getRemoved())), "\n";
```

```text
+2 -1
project/tests, project/tests/AppTest.php
project/README.md
```

The comparison works on paths: a folder that appears with a new file counts
as added, and the root never counts. File contents play no part.

The result answers:

- `getAdded()`, `getRemoved()`, `getUnchanged()`: the nodes, keyed by path.
- `getAddedCount()`, `getRemovedCount()`, `getUnchangedCount()`: their
  numbers.
- `hasChanges()`: `true` when a path was added or removed.
- `getSummary()`: the counts as `+2 -1`.

## Print the result

`DiffPrinter` writes the result for a terminal or a review:

```php
// Continued from the previous snippet.

use Alto\Tree\Diff\DiffPrinter;

$printer = new DiffPrinter();

echo $printer->print($diff, ['show_unchanged' => true]);
```

```text
- project/README.md
+ project/tests
+ project/tests/AppTest.php
  project/src
  project/src/App.php
```

`print()` lists removed, then added paths, and the unchanged ones with
`show_unchanged`. Two other formats exist:

```php
// Continued from the previous snippet.

echo $printer->printSummary($diff);
```

```text
Diff Summary
========================================
Added: 1 file, 1 directory | Removed: 1 file

Added:
  + [DIR] project/tests
  + [FILE] project/tests/AppTest.php

Removed:
  - [FILE] project/README.md
```

`printUnified($diff, 'before', 'after')` writes the same lines under
`--- before` and `+++ after` headers, in the shape of a unified diff. It
lists paths: no tool can apply it as a patch.
