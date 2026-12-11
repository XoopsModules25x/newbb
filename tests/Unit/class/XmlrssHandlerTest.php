<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\XmlrssHandler;

/**
 * Class XmlrssHandlerTest.
 *
 * @covers \XoopsModules\Newbb\XmlrssHandler
 */
final class XmlrssHandlerTest extends TestCase
{
    private XmlrssHandler $xmlrssHandler;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->xmlrssHandler = new XmlrssHandler();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->xmlrssHandler);
    }

    public function testCreate(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGet(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
