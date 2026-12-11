<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\IconHandler;

class IconHandlerTest extends TestCase
{
    public function initializesPropertiesCorrectly()
    {
        $iconHandler = new IconHandler();

        $this->assertEmpty($iconHandler->forumImage);
        $this->assertEmpty($iconHandler->images);
        $this->assertSame('', $iconHandler->prefix);
        $this->assertSame('.png', $iconHandler->postfix);
    }

    public function returnsCorrectInstance()
    {
        $instance1 = IconHandler::getInstance();
        $instance2 = IconHandler::getInstance();

        $this->assertSame($instance1, $instance2);
    }

    public function returnsCorrectPathForExistingType()
    {
        $iconHandler = new IconHandler();
        $iconHandler->template = (object)['currentTheme' => (object)['path' => '/theme/path']];

        $path = $iconHandler->getPath('icon', 'newbb', '', 'images');

        $this->assertStringContainsString('/theme/path/modules/newbb/images/icon', $path);
    }

    public function returnsCorrectPathForDefaultType()
    {
        $iconHandler = new IconHandler();
        $iconHandler->template = (object)['currentTheme' => (object)['path' => '/theme/path']];

        $path = $iconHandler->getPath('nonexistent', 'newbb', 'default', 'images');

        $this->assertStringContainsString('/theme/path/modules/newbb/images/default', $path);
    }

    public function setsAndGetsImageCorrectly()
    {
        $iconHandler = new IconHandler();
        $iconHandler->template = (object)['currentTheme' => (object)['path' => '/theme/path']];
        $iconHandler->init();

        $iconHandler->setImage('testImage', 'Test Alt', 'Test Extra');
        $image = $iconHandler->getImage('testImage');

        $this->assertStringContainsString('src="', $image);
        $this->assertStringContainsString('alt="Test Alt"', $image);
        $this->assertStringContainsString('Test Extra', $image);
    }

    public function assignsImageCorrectly()
    {
        $iconHandler = new IconHandler();
        $iconHandler->template = (object)['currentTheme' => (object)['path' => '/theme/path']];
        $iconHandler->init();

        $image = $iconHandler->assignImage('testImage', 'Test Alt', 'Test Extra');

        $this->assertStringContainsString('alt="Test Alt"', $image);
        $this->assertStringContainsString('title="Test Alt"', $image);
        $this->assertStringContainsString('Test Extra', $image);
    }

    public function rendersImagesCorrectly()
    {
        $iconHandler = new IconHandler();
        $iconHandler->template = $this->createMock(\XoopsTpl::class);
        $iconHandler->template->expects($this->once())->method('assign')->with($this->isType('array'));

        $iconHandler->setImage('testImage', 'Test Alt', 'Test Extra');
        $count = $iconHandler->render();

        $this->assertSame(1, $count);
    }
}
