<?php

namespace Tests\Unit\XoopsModules\Newbb;

use PHPUnit\Framework\TestCase;
use XoopsModules\Newbb\User;

/**
 * Class UserTest.
 *
 * @covers \XoopsModules\Newbb\User
 */
final class UserTest extends TestCase
{
    private User $user;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = new User();
    }

    /**
     * {@inheritdoc}
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        unset($this->user);
    }

    public function testGetUserbar(): void
    {
        global $isAdmin, $xoopsUser, $xoopsModuleConfig;

        $isAdmin                              = true;
        $xoopsModuleConfig['userbar_enabled'] = true;
        $xoopsUser                            = $this->createMock(XoopsUser::class);
        $xoopsUser->method('getVar')
                  ->willReturn(1);

        $mockUser = $this->createMock(XoopsUser::class);
        $mockUser->method('getVar')
                 ->willReturnMap(
                     [
                         ['uid', 0, 1],
                         ['user_viewemail', 0, true],
                         ['email', 0, 'test@example.com'],
                         ['url', 0, 'https://example.com'],
                         ['user_icq', 0, '123456'],
                         ['user_aim', 0, 'aimuser'],
                         ['user_yim', 0, 'yimuser'],
                         ['user_msnm', 0, 'msnuser'],
                     ]
                 );

        $this->user->user = $mockUser;

        $userbar = $this->user->getUserbar();

        $this->assertArrayHasKey('profile', $userbar);
        $this->assertArrayHasKey('pm', $userbar);
        $this->assertArrayHasKey('email', $userbar);
        $this->assertArrayHasKey('url', $userbar);
        $this->assertArrayHasKey('icq', $userbar);
        $this->assertArrayHasKey('aim', $userbar);
        $this->assertArrayHasKey('yim', $userbar);
        $this->assertArrayHasKey('msnm', $userbar);
    }

    public function testGetLevel(): void
    {
        global $xoopsModuleConfig;

        $xoopsModuleConfig['user_level'] = 1;

        $mockUser = $this->createMock(XoopsUser::class);
        $mockUser->method('getVar')
                 ->willReturnMap(
                     [
                         ['posts', 0, 100],
                         ['user_regdate', 0, time() - 86400 * 365],
                     ]
                 );

        $this->user->user = $mockUser;

        $level = $this->user->getLevel();

        $this->assertStringContainsString('Level', $level);
        $this->assertStringContainsString('HP', $level);
        $this->assertStringContainsString('MP', $level);
        $this->assertStringContainsString('EXP', $level);
    }

    public function testGetInfo(): void
    {
        global $xoopsConfig, $xoopsModuleConfig;

        $xoopsConfig['anonymous']             = 'Anonymous';
        $xoopsModuleConfig['show_realname']   = false;
        $xoopsModuleConfig['user_level']      = 1;
        $xoopsModuleConfig['userbar_enabled'] = true;

        $mockUser = $this->createMock(XoopsUser::class);
        $mockUser->method('isActive')
                 ->willReturn(true);
        $mockUser->method('getVar')
                 ->willReturnMap(
                     [
                         ['uid', 0, 1],
                         ['uname', 0, 'testuser'],
                         ['name', 0, 'Test User'],
                         ['user_avatar', 0, 'avatar.png'],
                         ['user_from', 0, 'Test City'],
                         ['user_regdate', 0, time() - 86400 * 365],
                         ['last_login', 0, time() - 86400],
                         ['posts', 0, 100],
                         ['user_sig', 0, 'Test Signature'],
                     ]
                 );

        $this->user->user = $mockUser;

        $info = $this->user->getInfo($mockUser);

        $this->assertArrayHasKey('uid', $info);
        $this->assertArrayHasKey('name', $info);
        $this->assertArrayHasKey('link', $info);
        $this->assertArrayHasKey('avatar', $info);
        $this->assertArrayHasKey('rank', $info);
        $this->assertArrayHasKey('groups', $info);
        $this->assertArrayHasKey('from', $info);
        $this->assertArrayHasKey('regdate', $info);
        $this->assertArrayHasKey('last_login', $info);
        $this->assertArrayHasKey('posts', $info);
        $this->assertArrayHasKey('level', $info);
        $this->assertArrayHasKey('userbar', $info);
        $this->assertArrayHasKey('signature', $info);
    }
}
