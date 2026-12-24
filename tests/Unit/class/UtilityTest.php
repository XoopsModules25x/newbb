<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Utility;

/**
 * Class UtilityTest.
 *
 * @covers \XoopsModules\Newbb\Utility
 */
final class UtilityTest extends TestCase
{
    private Utility $utility;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->utility = new Utility();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->utility);
    }

    public function testCleanCache(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testUserIsAdmin(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
