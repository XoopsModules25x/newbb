<?php

namespace Tests\Unit\XoopsModules\Newbb;

use ReflectionClass;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Post;
use XoopsModules\Newbb\Tree;

#[CoversClass(Tree::class)]
final class TreeTest extends TestCase
{
    private Tree $tree;

    private string $table_name;

    private string $id_name;

    private string $pid_name;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->table_name = '42';
        $this->id_name = '42';
        $this->pid_name = '42';
        $this->tree = new Tree($this->table_name, $this->id_name, $this->pid_name);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->tree);
        unset($this->table_name);
        unset($this->id_name);
        unset($this->pid_name);
    }

    public function testSetPrefix(): void
    {
        $expected = '42';
        $property = (new ReflectionClass(Tree::class))
            ->getProperty('prefix');
        $this->tree->setPrefix($expected);
        $this->assertSame($expected, $property->getValue($this->tree));
    }

    public function testGetAllPostArray(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetPostArray(): void
    {
        $expected = [$this->createStub(Post::class)];
        $property = (new ReflectionClass(Tree::class))
            ->getProperty('postArray');
        $this->tree->setPostArray($expected);
        $this->assertSame($expected, $property->getValue($this->tree));
    }

    public function testGetPostTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
