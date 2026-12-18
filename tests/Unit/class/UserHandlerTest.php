<?php

namespace Tests\Unit\XoopsModules\Newbb;

use ReflectionClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\UserHandler;

/**
 * Class UserHandlerTest.
 *
 * @covers \XoopsModules\Newbb\UserHandler
 */
final class UserHandlerTest0 extends TestCase
{
    private UserHandler $userHandler;

    private bool $enableGroup;

    private bool $enableOnline;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->enableGroup = true;
        $this->enableOnline = true;
        $this->userHandler = new UserHandler($this->enableGroup, $this->enableOnline);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->userHandler);
        unset($this->enableGroup);
        unset($this->enableOnline);
    }

    public function testLoadUserInfo(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testLoadUserOnline(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testLoadUserDigest(): void
    {
        /** @todo This test is incomplete. */
        $this->markTestIncomplete();
    }

    public function testGetUsers(): void
    {
        $expected = [];
        $property = (new ReflectionClass(UserHandler::class))
            ->getProperty('users');
        $property->setValue($this->userHandler, $expected);
        $this->assertSame($expected, $this->userHandler->getUsers());
    }
}

/**
 * Class UserHandlerTest.
 *
 * @covers \XoopsModules\Newbb\UserHandler
 */
final class UserHandlerTest extends TestCase
{
    private UserHandler $userHandler;

    private bool $enableGroup;

    private bool $enableOnline;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->enableGroup = true;
        $this->enableOnline = true;
        $this->userHandler = new UserHandler($this->enableGroup, $this->enableOnline);
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->userHandler);
        unset($this->enableGroup);
        unset($this->enableOnline);
    }

    public function testLoadUserInfo(): void
    {
        $this->userHandler->users = [1 => 'User1', 2 => 'User2'];
        $this->userHandler->loadUserInfo();
        $userlist = (new ReflectionClass(UserHandler::class))
            ->getProperty('userlist');
        $userlist->setAccessible(true);
        $this->assertNotEmpty($userlist->getValue($this->userHandler));
    }

    public function testLoadUserOnline(): void
    {
        $this->userHandler->users = [1 => 'User1', 2 => 'User2'];
        $this->userHandler->loadUserOnline();
        $userlist = (new ReflectionClass(UserHandler::class))
            ->getProperty('userlist');
        $userlist->setAccessible(true);
        $this->assertArrayHasKey('status', $userlist->getValue($this->userHandler)[1]);
    }

    public function testLoadUserDigest(): void
    {
        $this->userHandler->users = [1 => 'User1', 2 => 'User2'];
        $this->userHandler->loadUserDigest();
        $userlist = (new ReflectionClass(UserHandler::class))
            ->getProperty('userlist');
        $userlist->setAccessible(true);
        $this->assertArrayHasKey('digests', $userlist->getValue($this->userHandler)[1]);
    }

    public function testGetUsers(): void
    {
        $expected = [];
        $property = (new ReflectionClass(UserHandler::class))
            ->getProperty('users');
        $property->setValue($this->userHandler, $expected);
        $this->assertSame($expected, $this->userHandler->getUsers());
    }
}
