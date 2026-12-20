<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2026-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace Alto\Tree\Tests\Provider;

use Alto\Tree\Provider\GitProvider;
use Alto\Tree\Provider\NodeData;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(GitProvider::class)]
#[CoversClass(NodeData::class)]
class GitProviderTest extends TestCase
{
    private string $workspace;

    protected function setUp(): void
    {
        $this->workspace = sys_get_temp_dir() . '/alto-tree-git-' . bin2hex(random_bytes(6));
        mkdir($this->workspace);
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->workspace);
    }

    public function testReadsRepositoryWithSpaceInPath(): void
    {
        $repository = $this->createRepository('My Projects');

        $provider = new GitProvider($repository);

        $this->assertSame(
            ['My Projects/README.md', 'My Projects/src', 'My Projects/src/App.php'],
            $this->paths($provider),
        );
    }

    public function testDoesNotRunShellCodeFromPath(): void
    {
        $repository = $this->createRepository('repo;echo injected');

        $provider = new GitProvider($repository);

        $this->assertSame(
            ['repo;echo injected/README.md', 'repo;echo injected/src', 'repo;echo injected/src/App.php'],
            $this->paths($provider),
        );
    }

    /**
     * @return list<string>
     */
    private function paths(GitProvider $provider): array
    {
        $paths = array_map(static fn(NodeData $node): string => $node->path, $provider->getNodes());
        sort($paths);

        return $paths;
    }

    private function createRepository(string $name): string
    {
        $repository = $this->workspace . '/' . $name;
        mkdir($repository . '/src', 0o777, true);
        file_put_contents($repository . '/README.md', "# Project\n");
        file_put_contents($repository . '/src/App.php', "<?php\n");

        $this->git($repository, ['init', '--quiet']);
        $this->git($repository, ['add', 'README.md', 'src/App.php']);

        return $repository;
    }

    /**
     * @param list<string> $arguments
     */
    private function git(string $repository, array $arguments): void
    {
        $process = proc_open(['git', '-C', $repository, ...$arguments], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        $this->assertIsResource($process);
        stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $this->assertSame(0, proc_close($process), (string) $error);
    }

    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($items as $item) {
            /** @var \SplFileInfo $item */
            $item->isDir() && !$item->isLink() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($directory);
    }
}
