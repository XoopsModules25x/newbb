<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\UserstatsHandler;

/**
 * Class UserstatsHandlerTest.
 *
 * @covers \XoopsModules\Newbb\UserstatsHandler
 */
final class UserstatsHandlerTest extends TestCase
{
    private UserstatsHandler $userstatsHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->userstatsHandler = new UserstatsHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->userstatsHandler);
        unset($this->db);
    }

    public function testGetInstance(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGet(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetStats(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
