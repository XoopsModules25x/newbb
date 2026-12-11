<?php

namespace Tests\Unit\XoopsModules\Newbb;


use Mockery;
use Mockery\Mock;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\GroupPermForm;

/**
 * Class GroupPermFormTest.
 *
 * @covers \XoopsModules\Newbb\GroupPermForm
 */
final class GroupPermFormTest extends TestCase
{
    private GroupPermForm $groupPermForm;

    private |Mock $title;

    private |Mock $modid;

    private |Mock $permname;

    private |Mock $permdesc;

    private string $url;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->title = Mockery::mock(::class);
        $this->modid = Mockery::mock(::class);
        $this->permname = Mockery::mock(::class);
        $this->permdesc = Mockery::mock(::class);
        $this->url = '42';
        $this->groupPermForm = new GroupPermForm($this->title, $this->modid, $this->permname, $this->permdesc, $this->url);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->groupPermForm);
        unset($this->title);
        unset($this->modid);
        unset($this->permname);
        unset($this->permdesc);
        unset($this->url);
    }

    public function testRender(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
