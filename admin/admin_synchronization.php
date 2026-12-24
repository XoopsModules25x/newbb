<?php declare(strict_types=1);

/**
 * newbb
 *
 * @copyright      2000-2026 XOOPS Project (https://xoops.org)
 * @license        GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author         Taiwen Jiang (phppp or D.J.) <php_pp@hotmail.com>
 * @since          4.00
 */

use Xmf\Module\Admin;
use Xmf\Request;
use XoopsModules\Newbb\{
    TopicHandler,
    Utility
};

/** @var Admin $adminObject */
/** @var TopicHandler $topicHandler */

// irmtfan - TODO - should be changed completly with Newbb new function newbbSynchronization
require_once __DIR__ . '/admin_header.php';
xoops_cp_header();
require_once \dirname(__DIR__) . '/include/functions.recon.php';
$form = '';
$form .= $adminObject->displayNavigation(basename(__FILE__));

$type = Request::getString('type', '', 'POST');
if ($type !== '') {
    Utility::requireFormToken();
}
$start = max(0, Request::getInt('start', 0, 'POST'));
$limit = max(1, Request::getInt('limit', 1000, 'POST'));

switch ($type) {
    // irmtfan rewrite forum sync
    case 'forum':
        $result = newbbSynchronization('forum');
        if (!empty($result)) {
            redirect_header('admin_synchronization.php', 2, _AM_NEWBB_SYNC_TYPE_FORUM . '<br>' . _AM_NEWBB_DATABASEUPDATED);
        }
        break;
    // irmtfan rewrite topic sync
    case 'topic':
        // /** @var Newbb\TopicHandler $topicHandler */
        //        $topicHandler = \XoopsModules\Newbb\Helper::getInstance()->getHandler('Topic');
        $criteria = new \Criteria('approved', 1);
        if ($start >= ($count = $topicHandler->getCount($criteria))) {
            break;
        }
        $criteria->setStart($start);
        $criteria->setLimit($limit);
        $topicObjs = $topicHandler->getAll($criteria);
        foreach ($topicObjs as $tObj) {
            $topicHandler->synchronization($tObj);
        }
        if ($start + $limit >= $count) {
            newbbSynchronization('topic');
        }
        break;
    // irmtfan rewrite post sync
    case 'post':
        $result = newbbSynchronization('post');
        if (!empty($result)) {
            redirect_header('admin_synchronization.php', 2, _AM_NEWBB_SYNC_TYPE_POST . '<br>' . _AM_NEWBB_DATABASEUPDATED);
        }
        break;
    // irmtfan - user is not in recon functions - only here
    case 'user':
        /** @var \XoopsUserHandler $userHandler */
        $userHandler = xoops_getHandler('user');
        if ($start >= ($count = $userHandler->getCount())) {
            break;
        }
        $db = $GLOBALS['xoopsDB'];
        $sql = 'SELECT uid FROM ' . $db->prefix('users') . " ORDER BY uid LIMIT {$start}, {$limit}";
        $users = Utility::queryAndCheck($db, $sql);
        while ($userRow = $users->fetch_row()) {
            $uid = (int) $userRow[0];
            $sql = 'SELECT COUNT(*), COUNT(CASE WHEN topic_digest > 0 THEN 1 END) FROM '
                . $db->prefix('newbb_topics') . " WHERE topic_poster = {$uid}";
            [$topics, $digests] = Utility::queryAndCheck($db, $sql)->fetch_row();
            $sql = 'SELECT COUNT(*), COALESCE(MAX(post_time), 0) FROM '
                . $db->prefix('newbb_posts') . " WHERE uid = {$uid}";
            [$posts, $lastpost] = Utility::queryAndCheck($db, $sql)->fetch_row();
            $sql = 'REPLACE INTO ' . $db->prefix('newbb_user_stats')
                . " SET uid = {$uid}, user_topics = {$topics}, user_posts = {$posts},"
                . " user_digests = {$digests}, user_lastpost = {$lastpost}";
            if (!$db->exec($sql)) {
                redirect_header('admin_synchronization.php', 2, _AM_NEWBB_DATABASEERROR);
            }
        }
        break;
    // irmtfan rewrite stats reset
    case 'stats':
        newbbSynchronization('stats');
        break;
    // START irmtfan add read sync
    case 'read':
        $result = newbbSynchronization(['readtopic', 'readforum']);
        if (!empty($result)) {
            redirect_header('admin_synchronization.php', 2, _AM_NEWBB_SYNC_TYPE_READ . '<br>' . _AM_NEWBB_DATABASEUPDATED);
        }
        break;
    // END irmtfan add read sync
    case 'misc':
        newbbSynchronization();
        break;
}

if (isset($count) && in_array($type, ['topic', 'user'], true) && $start < $count) {
    $next = min($start + $limit, $count);
    $progress = _AM_NEWBB_SYNCHING . " {$count}: {$start} - {$next}";
    if ($next < $count) {
        xoops_confirm(['type' => $type, 'start' => $next, 'limit' => $limit], 'admin_synchronization.php', $progress);
        require_once __DIR__ . '/admin_footer.php';
        return;
    }
    redirect_header('admin_synchronization.php', 2, $progress);
}

foreach (['forum', 'topic', 'post', 'user', 'read', 'stats', 'misc'] as $operation) {
    $form .= '<form action="admin_synchronization.php" method="post">';
    $form .= $GLOBALS['xoopsSecurity']->getTokenHTML();
    $form .= '<div style="padding: 10px 2px;">';
    $form .= '<h2>' . constant('_AM_NEWBB_SYNC_TYPE_' . strtoupper($operation)) . '</h2>';
    $form .= '<input type="hidden" name="type" value="' . $operation . '">';
    if (in_array($operation, ['topic', 'user'], true)) {
        $form .= _AM_NEWBB_SYNC_ITEMS . '<input type="number" min="1" name="limit" value="1000">';
    }
    $form .= '<input type="submit" name="submit" value="' . _SUBMIT . '">';
    $form .= '</div></form>';
}
echo "<table width='100%' border='0' cellspacing='1' class='outer'>" . "<tr><td class='odd'>";
echo $form;
echo '</td></tr></table>';
echo '<fieldset>';
echo '<legend>&nbsp;' . _MI_NEWBB_ADMENU_SYNC . '&nbsp;</legend>';
echo _AM_NEWBB_HELP_SYNC_TAB;
echo '</fieldset>';
require_once __DIR__ . '/admin_footer.php';
