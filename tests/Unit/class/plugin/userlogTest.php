<?php

namespace Tests\Unit\XoopsModules\Newbb\Plugin;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Plugin\userlog;

/**
 * Class userlogTest.
 *
 * @copyright XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @author irmtfan (irmtfan@yahoo.com)
 * @author XOOPS Project <www.xoops.org> <www.xoops.ir>
 *
 * @covers \XoopsModules\Newbb\Plugin\userlog
 */
final class userlogTest extends TestCase
{
    private userlog $userlog;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @todo Correctly instantiate tested object to use it. */
        $this->userlog = new userlog();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->userlog);
    }

    public function testItem(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
