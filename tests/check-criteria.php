<?php declare(strict_types=1);

/**
 * Run with php tests/check-criteria.php [path/to/htdocs] and PDO SQLite.
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

use XoopsModules\Newbb\ModerateHandler;

if ('cli' !== PHP_SAPI) {
    exit;
}

define('XOOPS_ROOT_PATH', $argv[1] ?? dirname(__DIR__, 3));
require XOOPS_ROOT_PATH . '/class/criteria.php';

class XoopsDatabase extends PDO
{
}

function checkResult(mixed $expected, mixed $actual, string $scenario): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($scenario . ' returned ' . var_export($actual, true));
    }
}

function newbbIsAdmin(int $forum): bool
{
    return false;
}

class XoopsPersistableObjectHandler
{
    public function __construct(protected XoopsDatabase $db)
    {
    }

    public function getAll(CriteriaCompo $criteria): array
    {
        return $this->db->query('SELECT * FROM bans ' . $criteria->renderWhere($this->db))->fetchAll();
    }
}

require dirname(__DIR__) . '/class/ModerateHandler.php';
$xoopsDB = new XoopsDatabase('sqlite::memory:');
$xoopsDB->exec('CREATE TABLE bans (uid INTEGER, forum_id INTEGER, mod_end INTEGER)');
$xoopsDB->exec('INSERT INTO bans VALUES (7, 0, 4102444800), (8, 3, 4102444800), (8, 5, 4102444800), (9, 3, 1)');
$handler = new ModerateHandler($xoopsDB);
foreach ([3, 4, 5] as $forum) {
    checkResult(false, $handler->verifyUser(7, '', $forum), 'Global ban');
    checkResult($forum === 4, $handler->verifyUser(8, '', $forum), 'Forum-specific ban');
    checkResult(true, $handler->verifyUser(9, '', $forum), 'Expired ban');
}
echo "Moderation filters passed.\n";
