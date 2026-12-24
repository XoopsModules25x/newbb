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
    public function escape(string $term): string
    {
        return str_replace("'", "''", $term);
    }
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

class SearchFixture
{
    public static array $ids = [];
    public static array $forums = [3, 4];
    public static array $view = [3, 4];

    public static function getInstance(): self
    {
        return new self();
    }

    public function getHandler(string $name): self
    {
        return $this;
    }

    public function getIdsByValues(int $forum): array
    {
        return self::$forums;
    }

    public function getIdsByPermission(string $permission): array
    {
        checkResult('view', $permission, 'Search must check view rights');
        return self::$view;
    }

    public function getAll(): array
    {
        return [];
    }

    public function getPostsByLimit(CriteriaCompo $criteria): array
    {
        global $xoopsDB;
        $sql = 'SELECT p.id FROM posts p JOIN bodies t ON t.id = p.id '
            . $criteria->renderWhere($xoopsDB) . ' ORDER BY p.id';
        self::$ids = $xoopsDB->query($sql)->fetchAll(PDO::FETCH_COLUMN);
        return [];
    }

    public function path(string $path): string
    {
        return dirname(__DIR__) . '/include/functions.ini.php';
    }
}

class_alias(SearchFixture::class, 'XoopsModules\Newbb\Helper');
define('NEWBB_FUNCTIONS_INI', true);
$xoops = new SearchFixture();
$xoopsModule = new stdClass();
$xoopsModuleConfig = [];
require dirname(__DIR__) . '/include/search.inc.php';
$xoopsDB->exec('CREATE TABLE posts (id INTEGER, approved INTEGER, forum_id INTEGER, uid INTEGER, subject TEXT)');
$xoopsDB->exec("INSERT INTO posts VALUES (1,1,3,7,'alpha'),(2,1,4,8,'other'),(3,1,3,9,'alpha'),
    (4,0,3,7,'alpha'),(5,1,5,8,'alpha')");
$xoopsDB->exec('CREATE TABLE bodies (id INTEGER, post_text TEXT)');
$xoopsDB->exec("INSERT INTO bodies VALUES (1,'beta'),(2,'beta'),(3,'other'),(4,'beta'),(5,'beta')");

foreach (['AND' => [1], 'OR' => [1, 2, 3]] as $mode => $expected) {
    newbb_search(['alpha', 'beta'], $mode, 10, 0, 0);
    checkResult($expected, SearchFixture::$ids, 'Subject or body with ' . $mode);
}
newbb_search([], 'AND', 10, 0, 8);
checkResult([2], SearchFixture::$ids, 'One author');
newbb_search([], 'AND', 10, 0, [7, 9]);
checkResult([1, 3], SearchFixture::$ids, 'Multiple authors');
echo "Keyword and author searches passed.\n";

SearchFixture::$view = [4, 5];
newbb_search(['beta'], 'AND', 10, 0, 0);
checkResult([2], SearchFixture::$ids, 'Only forums with both access and view');
SearchFixture::$view = [];
SearchFixture::$ids = [];
checkResult([], newbb_search(['beta'], 'AND', 10, 0, 0), 'Access without view');
checkResult([], SearchFixture::$ids, 'Access without view must skip post selection');
echo "Access and view filters passed.\n";

SearchFixture::$view = [3, 4];
SearchFixture::$forums = [];
foreach (['guest' => null, 'member' => (object) ['uid' => 7]] as $role => $xoopsUser) {
    SearchFixture::$ids = [];
    checkResult([], newbb_search(['beta'], 'AND', 10, 0, 0), "$role without forums");
    checkResult([], SearchFixture::$ids, "$role post selection without forums");
}

// These entry points build their criteria inline before rendering the whole page.
$search = file_get_contents(dirname(__DIR__) . '/search.php');
checkResult(2, preg_match_all('/\$criteriaExtra->add\([^\n]+, \'OR\'\);/', $search), 'Since and topic alternatives');

$unread = file_get_contents(dirname(__DIR__) . '/viewpost.php');
checkResult(true, str_contains($unread, 'AND r.post_id >= p.post_id'), 'Unread join excludes posts at or below last read marker');
checkResult(false, str_contains($unread, 'r.`post_id`'), 'Unread filter does not pass unescaped column reference to Criteria');
$missingMarker = <<<'PHP'
$criteria_status_post->add(new \Criteria('r.read_id', null, 'IS NULL'));
PHP;
checkResult(true, str_contains($unread, $missingMarker), 'Unread posts without a matching read marker remain included');
checkResult(true, str_contains($unread, '$criteria_post->add($criteria_status_post);'), 'Unread group applied to posts');
checkResult(true, str_contains($unread, '$criteria_count = $criteria_post;'), 'Unread count uses the same filter');

$xoopsDB->exec('CREATE TABLE unread_posts (post_id INTEGER, topic_id INTEGER, approved INTEGER)');
$xoopsDB->exec('INSERT INTO unread_posts VALUES (5, 100, 1), (10, 100, 1), (15, 100, 1), (16, 100, 0), (7, 200, 1)');
$xoopsDB->exec('CREATE TABLE reads_topic (read_id INTEGER, read_item INTEGER, uid INTEGER, post_id INTEGER)');
$xoopsDB->exec('INSERT INTO reads_topic VALUES (1, 100, 7, 10), (2, 200, 99, 20)');
$readUid = 7;
$join = ' LEFT JOIN reads_topic AS r ON r.read_item = p.topic_id AND r.uid = ' . $readUid . ' AND r.post_id >= p.post_id ';
$criteriaPost = new CriteriaCompo();
$criteriaPost->add(new Criteria('p.approved', 1));
$criteriaStatusPost = new CriteriaCompo();
$criteriaStatusPost->add(new Criteria('r.read_id', null, 'IS NULL'));
$criteriaPost->add($criteriaStatusPost);
$criteriaCount = $criteriaPost;
$unreadIds = $xoopsDB->query(
    'SELECT p.post_id FROM unread_posts AS p' . $join . $criteriaPost->renderWhere($xoopsDB) . ' ORDER BY p.post_id'
)->fetchAll(PDO::FETCH_COLUMN);
$unreadCount = (int) $xoopsDB->query(
    'SELECT COUNT(*) FROM unread_posts AS p' . $join . $criteriaCount->renderWhere($xoopsDB)
)->fetchColumn();
checkResult([7, 15], $unreadIds, 'Unread post query excludes already-read and unapproved posts');
checkResult(2, $unreadCount, 'Unread count matches unread post rows');
echo "Since, topic and unread join contracts passed.\n";

$forumHandlerSrc = file_get_contents(dirname(__DIR__) . '/class/ForumHandler.php');
$topicHandlerSrc = file_get_contents(dirname(__DIR__) . '/class/TopicHandler.php');
$postHandlerSrc = file_get_contents(dirname(__DIR__) . '/class/PostHandler.php');
checkResult(true, str_contains($forumHandlerSrc, "\$topicHandler->deleteAll(new \Criteria('forum_id', \$forum->getVar('forum_id')), true, true);"), 'ForumHandler::delete() passes $asObject = true');
checkResult(true, str_contains($topicHandlerSrc, "\$this->deleteAll(new \Criteria('topic_time', 0), true, true);"), 'TopicHandler::cleanOrphan() passes $asObject = true');
checkResult(true, str_contains($postHandlerSrc, "\$this->deleteAll(new \Criteria('post_time', 0), true, true);"), 'PostHandler::cleanOrphan() passes $asObject = true');
echo "Cascading deleteAll contracts passed.\n";
