<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\ReadHandler;

#[CoversClass(ReadHandler::class)]
final class ReadHandlerTest extends TestCase
{
    private ReadHandler $readHandler;

    protected function setUp(): void
    {
        parent::setUp();

        $this->readHandler = new ReadHandler($this->createStub(XoopsDatabase::class), 'forum');
    }

    public function testClearGarbage(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetRead(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetReadCookie(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetReadDb(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetRead(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetReadCookie(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetReadDb(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testIsReadItems(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testIsReadItemsCookie(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testIsReadItemsDb(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testClearDuplicate(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
