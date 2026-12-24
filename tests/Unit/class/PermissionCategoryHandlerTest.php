<?php

namespace Tests\Unit\XoopsModules\Newbb;

use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsDatabase;
use XoopsModules\Newbb\PermissionCategoryHandler;

/**
 * Class PermissionCategoryHandlerTest.
 *
 * @covers \XoopsModules\Newbb\PermissionCategoryHandler
 */
final class PermissionCategoryHandlerTest extends TestCase
{
    private PermissionCategoryHandler $permissionCategoryHandler;

    private XoopsDatabase|Mock $db;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Mockery::mock(XoopsDatabase::class);
        $this->permissionCategoryHandler = new PermissionCategoryHandler($this->db);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->permissionCategoryHandler);
        unset($this->db);
    }

    public function testGetValidItems(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testDeleteByCategory(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetCategoryPermission(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
