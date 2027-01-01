# Build a tree from paths, folders, or Git

`TreeBuilder` reads a hierarchy from a source and returns a `Tree`: a list of
paths, a folder on disk, a Git repository, or a source of your own. Every
source gives the same objects, so printing, editing, and comparing work the
same on all of them.

## From paths

`fromPaths()` takes paths and the root they share:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromPaths([
    'project/src/App.php',
    'project/config/services.yaml',
    'project/bin/console',
], 'project');

echo (new TreePrinter())->print($tree);
```

```text
├── src
│   └── App.php
├── config
│   └── services.yaml
└── bin
    └── console
```

A path carries no type, so the builder decides from the name: a last segment
with a dot is a file, any other segment a folder. `bin/console` becomes a
folder here. When names mislead, build from [your own
source](#from-your-own-source), which gives each node its type.

## From a folder

`fromFilesystem()` reads a folder and everything below it. Create a small
site in an empty working directory for this example and the Git example
below.

```bash
mkdir -p site/content/blog site/public site/var
printf '# Site\n' > site/README.md
touch site/content/index.md site/content/blog/hello.md
touch site/public/robots.txt site/var/cache.txt
```

Run the PHP examples from the same directory. The first one excludes
`var` and its contents.

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromFilesystem('site', ['exclude' => ['var']]);

echo (new TreePrinter())->print($tree, ['sort_by' => 'name']);
```

```text
├── content
│   ├── blog
│   │   └── hello.md
│   └── index.md
├── public
│   └── robots.txt
└── README.md
```

The order of the entries follows the filesystem: pass `sort_by` to the
printer for a stable order. The options are:

- `exclude` (list of strings, `[]`): leaves out each path, relative to the
  folder, that contains one of the strings or matches it as a shell pattern
  such as `*.log`. `log` also leaves out `catalog.md`.
- `include_hidden` (bool, `false`): reads the entries whose name starts with
  a dot.
- `max_depth` (int, `-1`): the deepest level read, counting the first level
  as 0; `-1` reads everything.
- `with_metadata` (bool, `false`): stores the size, modification time,
  permissions, and access flags of each entry in its `metadata` array.
- `follow_symlinks` (bool, `false`): reads the folders that symbolic links
  point to.

```php
use Alto\Tree\TreeBuilder;

$tree = TreeBuilder::fromFilesystem('site', ['with_metadata' => true]);

echo $tree->children['README.md']->metadata['size'], " bytes\n";
```

```text
7 bytes
```

`fromFilesystem()` throws `InvalidArgumentException` when the folder does not
exist.

## From a Git repository

`fromGit()` uses Git to list tracked files. This example creates a repository
and tracks the README and all files under `content`.

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\TreeBuilder;

exec('git -C site init -q && git -C site add README.md content');

$tracked = TreeBuilder::fromGit('site');

echo (new TreePrinter())->print($tracked);
```

```text
├── README.md
└── content
    ├── blog
    │   └── hello.md
    └── index.md
```

Untracked files, such as `public/robots.txt` here, stay out. The options
choose another list of files:

- `staged_only` (bool, `false`): the files staged for the next commit.
- `modified_only` (bool, `false`): the files changed and not yet staged.
- `diff` (string, `null`): the files changed between two references, such
  as `main..feature`.
- `commit` (string, `null`): the files of a commit or tag, such as `v1.0.0`.
- `branch` (string, `null`): the files of a branch.

A path that does not point to a Git repository raises `InvalidArgumentException`.
A failed Git command raises `RuntimeException`. The provider escapes the
repository path and references as shell arguments. Pass only trusted references
because Git can interpret a leading `-` as an option.

## From your own source

A source implements `TreeSourceProviderInterface`: `getRootPath()` names the
root, and `getNodes()` lists each node with its type, as `NodeData`:

```php
use Alto\Tree\Printer\TreePrinter;
use Alto\Tree\Provider\NodeData;
use Alto\Tree\Provider\TreeSourceProviderInterface;
use Alto\Tree\TreeBuilder;

$packages = new class implements TreeSourceProviderInterface {
    public function getRootPath(): string
    {
        return 'packages';
    }

    public function getNodes(): array
    {
        return [
            NodeData::directory('packages/alto.tree'),
            NodeData::file('packages/alto.tree/LICENSE'),
        ];
    }
};

echo (new TreePrinter())->print(TreeBuilder::from($packages));
```

```text
└── alto.tree
    └── LICENSE
```

`alto.tree` stays a folder and `LICENSE` a file, whatever their names. List
every folder between the root and a file: the builder attaches a node to its
parent only.
