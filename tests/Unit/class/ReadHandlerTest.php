<?php

namespace Tests\Unit\XoopsModules\Newbb;


use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\ReadHandler;

/**
 * Class ReadHandlerTest.
 *
 * @covers \XoopsModules\Newbb\ReadHandler
 */
final class ReadHandlerTest extends TestCase
{
    private ReadHandler $readHandler;

    private XoopsDatabase|Mock $db;

    private |Mock $type;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->type = Mockery::mock(::class);
        $this->readHandler = new ReadHandler($this->db, $this->type);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->readHandler);
        unset($this->db);
        unset($this->type);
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
