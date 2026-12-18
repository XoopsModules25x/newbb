<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Xmlrss;

/**
 * Class XmlrssTest.
 *
 * @covers \XoopsModules\Newbb\Xmlrss
 */
final class XmlrssTest extends TestCase
{
    private Xmlrss $xmlrss;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->xmlrss = new Xmlrss();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->xmlrss);
    }

    public function testSetVarRss(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testAddItem(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testCleanup(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
