<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\ReadforumHandler;

/**
 * Class ReadforumHandlerTest.
 *
 * @covers \XoopsModules\Newbb\ReadforumHandler
 */
final class ReadforumHandlerTest extends TestCase
{
    private ReadforumHandler $readforumHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->readforumHandler = new ReadforumHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->readforumHandler);
        unset($this->db);
    }

    public function testCleanOrphan(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetReadItems(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetReadItemsCookie(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetReadItemsDb(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSynchronization(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
