<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\IpCheck;

/**
 * Class IpCheckTest.
 *
 * @covers \XoopsModules\Newbb\IpCheck
 */
final class IpCheckTest extends TestCase
{
    private IpCheck $ipCheck;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->ipCheck = new IpCheck();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->ipCheck);
    }

    public function testAddressType(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testIsValidIpAddress(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
