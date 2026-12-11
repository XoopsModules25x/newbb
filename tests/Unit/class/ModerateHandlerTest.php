<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\ModerateHandler;

/**
 * Class ModerateHandlerTest.
 *
 * @covers \XoopsModules\Newbb\ModerateHandler
 */
final class ModerateHandlerTest extends TestCase
{
    private ModerateHandler $moderateHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->moderateHandler = new ModerateHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->moderateHandler);
        unset($this->db);
    }

    public function testClearGarbage(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testVerifyUser(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetLatest(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testCleanOrphan(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
