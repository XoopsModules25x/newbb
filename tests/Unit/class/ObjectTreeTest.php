<?php

namespace Tests\Unit\XoopsModules\Newbb;


use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\ObjectTree;

/**
 * Class ObjectTreeTest.
 *
 * @covers \XoopsModules\Newbb\ObjectTree
 */
final class ObjectTreeTest extends TestCase
{
    private ObjectTree $objectTree;

    private |Mock $objectArr;

    private mixed $rootId;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->objectArr = Mockery::mock(::class);
        $this->rootId = null;
        $this->objectTree = new ObjectTree($this->objectArr, $this->rootId);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->objectTree);
        unset($this->objectArr);
        unset($this->rootId);
    }

    public function testMakeTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function test_makeSelBoxOptions(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testMakeSelBox(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetAllChildObject(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testMakeObjectTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetAllChildArray(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testMakeArrayTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testMyGetParentForums(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetParentForums(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
