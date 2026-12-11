<?php

namespace Tests\Unit\XoopsModules\Newbb;


use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\GroupFormCheckBox;

/**
 * Class GroupFormCheckBoxTest.
 *
 * @covers \XoopsModules\Newbb\GroupFormCheckBox
 */
final class GroupFormCheckBoxTest extends TestCase
{
    private GroupFormCheckBox $groupFormCheckBox;

    private |Mock $caption;

    private |Mock $name;

    private |Mock $groupId;

    private mixed $values;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->caption = Mockery::mock(::class);
        $this->name = Mockery::mock(::class);
        $this->groupId = Mockery::mock(::class);
        $this->values = null;
        $this->groupFormCheckBox = new GroupFormCheckBox($this->caption, $this->name, $this->groupId, $this->values);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->groupFormCheckBox);
        unset($this->caption);
        unset($this->name);
        unset($this->groupId);
        unset($this->values);
    }

    public function test_renderOptionTree(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
