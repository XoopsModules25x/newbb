<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\GroupPermForm;

#[CoversClass(GroupPermForm::class)]
final class GroupPermFormTest extends TestCase
{
    private GroupPermForm $groupPermForm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->groupPermForm = new GroupPermForm('Forum permissions', 1, 'forum_view', 'View topics');
    }

    public function testRender(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
