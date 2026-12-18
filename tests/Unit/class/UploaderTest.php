<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\Uploader;

/**
 * Class UploaderTest.
 *
 * @covers \XoopsModules\Newbb\Uploader
 */
final class UploaderTest extends TestCase
{
    private Uploader $uploader;

    private string $uploadDir;

    private array $allowedMimeTypes;

    private int $maxFileSize;

    private int $maxWidth;

    private int $maxHeight;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->uploadDir = '42';
        $this->allowedMimeTypes = [];
        $this->maxFileSize = 42;
        $this->maxWidth = 42;
        $this->maxHeight = 42;
        $this->uploader = new Uploader($this->uploadDir, $this->allowedMimeTypes, $this->maxFileSize, $this->maxWidth, $this->maxHeight);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->uploader);
        unset($this->uploadDir);
        unset($this->allowedMimeTypes);
        unset($this->maxFileSize);
        unset($this->maxWidth);
        unset($this->maxHeight);
    }

    public function testSetCheckMediaTypeByExt(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetImageSizeCheck(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testSetFileSizeCheck(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetExt(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }
}
