<?php

namespace Tests\Unit\XoopsModules\Newbb;

use ReflectionClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\TopicRenderer;

/**
 * Class TopicRendererTest.
 *
 * @author D.J. (phppp)
 * @copyright copyright &copy; Xoops Project
 *
 * @covers \XoopsModules\Newbb\TopicRenderer
 */
final class TopicRendererTest extends TestCase
{
    private TopicRenderer $topicRenderer;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->topicRenderer = new TopicRenderer();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->topicRenderer);
    }

    public function testGetInstance(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testInit(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetVar(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetVars(): void
    {
        $expected = [];
        $property = (new ReflectionClass(TopicRenderer::class))
            ->getProperty('vars');
        $this->topicRenderer->setVars($expected);
        $this->assertSame($expected, $property->getValue($this->topicRenderer));
    }

    public function testSetVarsFromRequest(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testMyParseStatus(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testParseVar(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testParseVars(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetSort(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetHeader(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetStatus(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildSelection(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildSearch(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildHeaders(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildFilters(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetTypes(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildTypes(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildCurrent(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testBuildPagenav(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetCount(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testRenderTopics(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetFromKeys(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
