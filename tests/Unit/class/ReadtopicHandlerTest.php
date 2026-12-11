<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\ReadtopicHandler;

/**
 * Class ReadtopicHandlerTest.
 *
 * @covers \XoopsModules\Newbb\ReadtopicHandler
 */
final class ReadtopicHandlerTest extends TestCase
{
    private ReadtopicHandler $readtopicHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->readtopicHandler = new ReadtopicHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->readtopicHandler);
        unset($this->db);
    }

    public function testCleanOrphan(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testClearGarbage(): void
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
