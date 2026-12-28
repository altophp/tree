# Visit every node of a tree

A traverser walks a tree and calls visitors on each node: to count, collect,
or check entries. `CollectorVisitor` lists the paths of files and folders:

```php
use Alto\Tree\Traverser\TreeTraverser;
use Alto\Tree\TreeBuilder;
use Alto\Tree\Visitor\CollectorVisitor;

$tree = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/tests/AppTest.php',
], 'project');

$collector = new CollectorVisitor();
$traverser = new TreeTraverser();
$traverser->addVisitor($collector);
$traverser->traverse($tree);

echo implode("\n", $collector->getFiles()), "\n";
echo implode("\n", $collector->getDirectories()), "\n";
echo $collector->getSummary(), "\n";
```

```text
project/src/App.php
project/tests/AppTest.php
project
project/src
project/tests
Found 2 files and 3 directories
```

The traverser goes depth first, in the order children were added. The
collector counts each folder it enters, the root included.

## Write a visitor

A visitor implements `VisitorInterface`, with three methods:

- `visitNode(TreeNode $node, int $depth)`: called for every node, the root
  first, at depth 0.
- `enterDirectory(TreeNode $node, int $depth)`: called before the children
  of a folder that has some.
- `leaveDirectory(TreeNode $node, int $depth)`: called after them.

```php
use Alto\Tree\Traverser\TreeTraverser;
use Alto\Tree\TreeBuilder;
use Alto\Tree\TreeNode;
use Alto\Tree\Visitor\VisitorInterface;

$tree = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/README.md',
    'project/tests/AppTest.php',
], 'project');

$phpFiles = new class implements VisitorInterface {
    public array $paths = [];

    public function visitNode(TreeNode $node, int $depth): void
    {
        if (!$node->isDir && str_ends_with($node->name, '.php')) {
            $this->paths[] = $node->path;
        }
    }

    public function enterDirectory(TreeNode $node, int $depth): void
    {
    }

    public function leaveDirectory(TreeNode $node, int $depth): void
    {
    }
};

$traverser = new TreeTraverser();
$traverser->addVisitor($phpFiles);
$traverser->traverse($tree);

echo implode("\n", $phpFiles->paths);
```

```text
project/src/App.php
project/tests/AppTest.php
```

A traverser takes several visitors, and calls them in the order you added
them, on each node.
