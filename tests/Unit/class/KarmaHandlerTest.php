<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\KarmaHandler;

/**
 * Class KarmaHandlerTest.
 *
 * @copyright XOOPS Project (https://xoops.org)
 * @license GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author Taiwen Jiang (phppp or D.J.) <phppp@users.sourceforge.net>
 *
 * @covers \XoopsModules\Newbb\KarmaHandler
 */
final class KarmaHandlerTest extends TestCase
{
    private KarmaHandler $karmaHandler;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->karmaHandler = new KarmaHandler();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->karmaHandler);
    }

    public function testGetUserKarma(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testCalculateUserKarma(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testUpdateUserKarma(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testWriteUserKarma(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testReadUserKarma(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
