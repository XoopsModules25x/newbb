<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\TypeHandler;

/**
 * Class TypeHandlerTest.
 *
 * @author D.J. (phppp)
 * @copyright copyright &copy; 2006 XOOPS Project
 *
 * @covers \XoopsModules\Newbb\TypeHandler
 */
final class TypeHandlerTest extends TestCase
{
    private TypeHandler $typeHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->typeHandler = new TypeHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->typeHandler);
        unset($this->db);
    }

    public function testGetByForum(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testUpdateByForum(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testDelete(): void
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
