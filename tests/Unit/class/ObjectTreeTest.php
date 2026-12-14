<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\ObjectTree;

#[CoversClass(ObjectTree::class)]
final class ObjectTreeTest extends TestCase
{
    private ObjectTree $objectTree;

    protected function setUp(): void
    {
        parent::setUp();

        $this->objectTree = new ObjectTree([]);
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
