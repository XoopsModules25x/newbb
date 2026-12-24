<?php declare(strict_types=1);

/**
 * Run with php tests/check-permission-template.php [path/to/xoops_lib/vendor/autoload.php].
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use XoopsModules\Newbb\PermissionForumHandler;

if ('cli' !== PHP_SAPI) {
    exit;
}

require ($argv[1] ?? dirname(__DIR__, 3) . '/xoops_lib/vendor/autoload.php');

const NEWBB_FUNCTIONS_INI = true;
const XOOPS_URL = 'https://example.org/xoops';
const XOOPS_GROUP_ADMIN = 11;
const XOOPS_GROUP_USERS = 12;
const XOOPS_GROUP_ANONYMOUS = 13;

class XoopsGroupPermHandler
{
}

function xoops_getHandler($name)
{
    if ('member' !== $name) {
        throw new RuntimeException("Unexpected handler: $name");
    }

    return new class {
        public function getGroupList(): array
        {
            return [11 => 'Webmasters', 12 => 'Registered Users', 13 => 'Anonymous', 14 => 'Custom'];
        }
    };
}

require dirname(__DIR__) . '/language/english/admin.php';
require dirname(__DIR__) . '/class/PermissionHandler.php';
require dirname(__DIR__) . '/class/PermissionForumHandler.php';

$dir = sys_get_temp_dir() . '/newbb-template-' . bin2hex(random_bytes(8));
$file = $dir . '/newbb_permission_template.php';
$handler = new class($file) extends PermissionForumHandler {
    public array $rights = [];

    public function __construct(string $file)
    {
        $this->templateFilename = $file;
    }

    public function validateRight($perm, $itemid, $groupid, $mid = null)
    {
        $this->rights[$groupid][$perm] = 1;
    }

    public function deleteRight($perm, $itemid, $groupid, $mid = null)
    {
        unset($this->rights[$groupid][$perm]);
    }
};

if (!mkdir($dir, 0700)) {
    throw new RuntimeException('Cannot create test directory');
}
try {
    $expected = [
        11 => array_fill_keys($handler->getValidPerms(true), 1),
        12 => array_fill_keys([
            'forum_access', 'forum_view', 'forum_post', 'forum_reply', 'forum_edit',
            'forum_vote', 'forum_attach', 'forum_signature', 'forum_print', 'forum_noapprove',
        ], 1),
    ];
    if ($expected != $handler->getTemplate()) {
        throw new RuntimeException('Wrong default selections for the admin form');
    }
    $notice = $handler->getTemplateNotice();
    if (null === $notice || !str_contains($notice, 'post without approval')
        || !str_contains($notice, 'Guests have no access to new forums')
        || !str_contains($notice, 'read the starter forum')
        || !str_contains($notice, 'href="' . XOOPS_URL . '/modules/newbb/admin/admin_permissions.php?action=template"')) {
        throw new RuntimeException('Missing guest policy or template link in the unsaved notice');
    }
    $handler->rights[13] = ['forum_access' => 1, 'forum_view' => 1];
    if (!$handler->applyTemplate(42, 7) || $expected != array_filter($handler->rights) || file_exists($file)) {
        throw new RuntimeException('Apply must grant exactly the defaults without writing a file');
    }

    $handler->grantStarterGuestAccess(42, 7);
    $starter = $expected + [13 => ['forum_access' => 1, 'forum_view' => 1]];
    if ($starter != array_filter($handler->rights) || file_exists($file) || $handler->getTemplate() != $expected) {
        throw new RuntimeException('Only the starter forum should grant guests access and view');
    }
    if (!$handler->applyTemplate(43, 7) || $expected != array_filter($handler->rights)) {
        throw new RuntimeException('Guest access must not carry over to another forum');
    }

    $saved = [12 => ['forum_view' => 1], 13 => ['forum_access' => 1, 'forum_view' => 1], 14 => ['forum_post' => 1]];
    if (!$handler->setTemplate($saved) || $saved !== $handler->getTemplate()) {
        throw new RuntimeException('Saved template must replace the defaults');
    }
    if (null !== $handler->getTemplateNotice()) {
        throw new RuntimeException('Saving a template must hide the notice');
    }
    if (!$handler->applyTemplate(42, 7) || $saved != array_filter($handler->rights)) {
        throw new RuntimeException('Groups omitted from the saved template must lose all previous rights');
    }
    unset($saved[13]);
    if (!$handler->setTemplate($saved) || !$handler->applyTemplate(42, 7)) {
        throw new RuntimeException('Cannot apply saved template without guest rights');
    }
    $handler->grantStarterGuestAccess(42, 7);
    if ($saved != array_filter($handler->rights)) {
        throw new RuntimeException('Starter forum must respect saved guest restrictions');
    }
    if (!$handler->setTemplate([]) || [] !== $handler->getTemplate() || null !== $handler->getTemplateNotice()) {
        throw new RuntimeException('An explicitly empty template must remain empty');
    }
} finally {
    if (file_exists($file)) {
        unlink($file);
    }
    rmdir($dir);
}

echo "PASS: direct member posting, starter-only guest access, template notice, saved overrides, omitted groups and empty selection\n";
