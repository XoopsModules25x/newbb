<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\GroupFormCheckBox;

#[CoversClass(GroupFormCheckBox::class)]
final class GroupFormCheckBoxTest extends TestCase
{
    private GroupFormCheckBox $groupFormCheckBox;

    protected function setUp(): void
    {
        parent::setUp();

        $this->groupFormCheckBox = new GroupFormCheckBox('Registered Users', 'forum_view', 2);
    }

    public function test_renderOptionTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
