<?php declare(strict_types=1);
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

if (PHP_SAPI !== 'cli') {
    exit;
}

define('XOOPS_VERSION', $argv[1] ?? 'XOOPS 2.7.4.2');
define('EXPECT_INSTALL', ($argv[2] ?? '') === 'accept');
define('XOOPS_URL', 'https://example.org');
$xoopsConfig = ['sitename' => 'Test', 'anonymous' => 'Guest'];
$root = dirname(__DIR__);
require $root . '/language/english/modinfo.php';
require $root . '/xoops_version.php';
if ($modversion['min_xoops'] !== '2.7.5') {
    throw new RuntimeException('Expected a minimum of XOOPS 2.7.5.');
}
require $root . '/' . $modversion['onInstall'];

class XoopsModule
{
    public string $error = '';

    public function getInfo(string $key): string|array
    {
        if ($key === 'tables' && EXPECT_INSTALL) {
            return [];
        }
        if ($key !== 'min_xoops') {
            throw new RuntimeException('Unexpected module lookup before refusal.');
        }
        return $GLOBALS['modversion'][$key];
    }

    public function setErrors(string $message): void
    {
        $this->error = $message;
    }
}

$module = new XoopsModule();
$result = xoops_module_pre_install_newbb($module);
if (EXPECT_INSTALL) {
    if ($result !== true || $module->error !== '') {
        throw new RuntimeException('A supported release was refused.');
    }
} elseif ($result !== false || !str_contains($module->error, '2.7.5') || !str_contains($module->error, XOOPS_VERSION)) {
    throw new RuntimeException('Expected a clean refusal with the required and installed versions.');
}
echo XOOPS_VERSION . " install check passed.\n";
