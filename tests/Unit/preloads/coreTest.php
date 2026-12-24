<?php

namespace Tests\Unit;

use NewbbCorePreload;
use PHPUnit\Framework\TestCase;

/**
 * Class NewbbCorePreloadTest.
 *
 * @covers \NewbbCorePreload
 */
final class NewbbCorePreloadTest extends TestCase
{
    private NewbbCorePreload $newbbCorePreload;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->newbbCorePreload = new NewbbCorePreload();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->newbbCorePreload);
    }

    public function testEventCoreIncludeCommonEnd(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
