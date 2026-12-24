<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Forum;

/**
 * Class ForumTest.
 *
 * @copyright XOOPS Project (https://xoops.org)
 * @license GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author Taiwen Jiang <phppp@users.sourceforge.net>
 *
 * @covers \XoopsModules\Newbb\Forum
 */
final class ForumTest extends TestCase
{
    private Forum $forum;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->forum = new Forum();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->forum);
    }

    public function testDispForumModerators(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
