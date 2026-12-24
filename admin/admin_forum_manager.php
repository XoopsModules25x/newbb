<?php declare(strict_types=1);

/**
 * @copyright    2000-2026 XOOPS Project (https://xoops.org)
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       Kazumi Ono (AKA onokazu) http://www.myweb.ne.jp/
 * @author       XOOPS Development Team
 */

use Xmf\Module\Helper\Cache;
use Xmf\Request;
use XoopsModules\Newbb\{
    Helper,
    Utility,
    ForumHandler,
    PermissionHandler,
    CategoryHandler
};

require_once __DIR__ . '/admin_header.php';

// --- Helper Functions ---

// Redirect helper; declared with a never-return type so that code after is unreachable.
if (!function_exists('redirectAndExit')) {
    /**
     * Redirects and exits.
     *
     * @param string $url
     * @param int    $time
     * @param string $message
     * @return never
     */
    function redirectAndExit(string $url, int $time, string $message): never
    {
        redirect_header($url, $time, $message);
        exit;
    }
}

// Safe conversion helper: returns an int if numeric, or 0.
if (!function_exists('safeInt')) {
    /**
     * Safely casts a mixed value to int.
     *
     * @return int
     */
    function safeInt(mixed $value): int
    {
        return is_numeric($value) ? intval($value) : 0;
    }
}

// Safe conversion helper: returns a string if scalar, or empty string.
if (!function_exists('safeStr')) {
    /**
     * Safely casts a mixed value to string.
     *
     * @return string
     */
    function safeStr(mixed $value): string
    {
        return is_scalar($value) ? strval($value) : '';
    }
}
if (!function_exists('adminLink')) {
    /**
     * @param string $url
     * @param string $icon
     * @param string $alt
     *
     * @return string
     */
    function adminLink(string $url, string $icon, string $alt = ''): string
    {
        return '<a href="' . $url . '">' . safeStr(newbbDisplayImage($icon, $alt)) . '</a>';
    }
}

// --- End Helpers ---

/** @var Helper $helper */
$helper = Helper::getInstance();
/** @var PermissionHandler $permHandler */
$permHandler = $helper->getHandler('Permission');
/** @var ForumHandler $forumHandler */
$forumHandler = $helper->getHandler('Forum');
/** @var CategoryHandler $categoryHandler */
$categoryHandler = $helper->getHandler('Category');

/** @var \xos_kernel_Xoops2|null $xoops */
$xoops = $GLOBALS['xoops'] ?? null;
if (!$xoops instanceof \xos_kernel_Xoops2) {
    require_once XOOPS_ROOT_PATH . '/class/xoopskernel.php';
    $xoops = new \xos_kernel_Xoops2();
}
require_once $xoops->path('class/xoopstree.php');
require_once $xoops->path('class/pagenav.php');
require_once dirname(__DIR__) . '/include/functions.forum.php';
require_once dirname(__DIR__) . '/include/functions.render.php';

xoops_cp_header();

/** @var \XoopsModule|null $xoopsModule */
$xoopsModule = $GLOBALS['xoopsModule'] ?? null;
/** @var \XoopsMySQLDatabase|null $xoopsDB */
$xoopsDB = $GLOBALS['xoopsDB'] ?? null;

$op       = Request::getCmd('op', Request::getCmd('op', '', 'POST'), 'GET');
$forum_id = Request::getInt('forum', 0, Request::getMethod() === 'POST' ? 'POST' : 'GET');
if ($xoopsModule instanceof \XoopsModule) {
    $dirname = safeStr($xoopsModule->getVar('dirname', 'n'));
} else {
    $dirname = 'newbb'; // fallback to your module's dirname
}

switch ($op) {
    case 'moveforum':
        if (Request::getInt('dest_forum', 0, 'POST')) {
            Utility::requireFormToken();
            Utility::cleanCache();
            $dest = Request::getInt('dest_forum', 0, 'POST');
            if ($dest > 0) {
                $pid = $dest;
                /** @var \XoopsModules\Newbb\Forum|null $forum_dest */
                $forum_dest = $forumHandler->get($pid);
                $cid        = ($forum_dest instanceof \XoopsModules\Newbb\Forum)
                    ? safeInt($forum_dest->getVar('cat_id'))
                    : 0;
                unset($forum_dest);
            } else {
                $cid = abs($dest);
                $pid = 0;
            }
            /** @var \XoopsModules\Newbb\Forum|null $forumObject */
            $forumObject = $forumHandler->get($forum_id);
            if (!$forumObject instanceof \XoopsModules\Newbb\Forum) {
                redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_ERR_FORUM_MOVED);
            }
            $forumObject->setVar('cat_id', $cid);
            $forumObject->setVar('parent_forum', $pid);
            if ($forumHandler->insert($forumObject)) {
                $subforums = newbbGetSubForum($forum_id);
                if (!empty($subforums)) {
                    $forums = array_map(
                        static fn($v): int => safeInt($v), array_values($subforums)
                    );
                    $forumHandler->updateAll('cat_id', $cid, new \Criteria('forum_id', $forums, 'IN'));
                }
                redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_FORUM_MOVED);
            } else {
                redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_ERR_FORUM_MOVED);
            }
        } else {
            $box = '<select name="dest_forum">';
            $box .= '<option value="0" selected>' . _SELECT . '</option>';
            $box .= newbbForumSelectBox([$forum_id], 'all', true, true);
            $box .= '</select>';

            echo "<table width='100%' border='0' cellspacing='1' class='outer'><tr><td class='odd'>";
            echo '<form action="admin_forum_manager.php" method="post" name="forummove" id="forummove">';
            echo $GLOBALS['xoopsSecurity']->getTokenHTML();
            echo '<input type="hidden" name="op" value="moveforum">';
            echo '<input type="hidden" name="forum" value="' . safeInt($forum_id) . '">';
            echo '<table border="0" cellpadding="1" cellspacing="0" align="center" valign="top" width="95%"><tr>';
            echo '<td class="bg2" align="center"><strong>' . _AM_NEWBB_MOVETHISFORUM . '</strong></td>';
            echo '</tr>';
            echo '<tr><td class="bg1" align="center">' . $box . '</td></tr>';
            echo '<tr><td align="center"><input type="submit" name="save" value="' . _GO . '" class="button"></td></tr>';
            echo '</table></form>';
            echo '</td></tr></table>';
        }
        break;

    case 'mergeforum':
        if (Request::getString('dest_forum', '', 'POST')) {
            Utility::requireFormToken();
            Utility::cleanCache();
            $dest_forum = Request::getInt('dest_forum', 0, 'POST');
            /** @var \XoopsModules\Newbb\Forum|null $forum_dest */
            $forum_dest = $forumHandler->get($dest_forum);
            if (!$forum_dest instanceof \XoopsModules\Newbb\Forum) {
                redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_ERR_FORUM_MOVED);
            }
            $cid = safeInt($forum_dest->getVar('cat_id'));
            if ($xoopsDB instanceof \XoopsMySQLDatabase) {
                $sql = 'UPDATE ' . $xoopsDB->prefix('newbb_posts') . ' SET forum_id=' . safeInt($dest_forum) . " WHERE forum_id=" . $forum_id;
                $xoopsDB->exec($sql);

                //                $sql = 'UPDATE ' . $xoopsDB->prefix('newbb_posts') . ' SET forum_id = ? WHERE forum_id = ?';
                //                $xoopsDB->queryF($sql, [$dest_forum, $forum_id]);

                $sql = 'UPDATE ' . $xoopsDB->prefix('newbb_topics') . ' SET forum_id=' . safeInt($dest_forum) . " WHERE forum_id=" . $forum_id;
                $xoopsDB->exec($sql);

                //                $sql = 'UPDATE ' . $xoopsDB->prefix('newbb_topics') . ' SET forum_id = ? WHERE forum_id = ?';
                //                $xoopsDB->queryF($sql, [$dest_forum, $forum_id]);

            }

            /** @var \XoopsModules\Newbb\Forum|null $forumObject */
            $forumObject = $forumHandler->get($forum_id);
            if (!$forumObject instanceof \XoopsModules\Newbb\Forum) {
                redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_ERR_FORUM_MOVED);
            }
            $forumHandler->updateAll('parent_forum', safeInt($dest_forum), new \Criteria('parent_forum', safeStr($forum_id)));
            $subforums = newbbGetSubForum($forum_id);
            if (!empty($subforums)) {
                $forums = array_map(
                    static fn($v): int => safeInt($v), array_values($subforums)
                );
                if ($cid !== safeInt($forumObject->getVar('cat_id'))) {
                    $forumHandler->updateAll('cat_id', $cid, new \Criteria('forum_id', $forums, 'IN'));
                }
            }

            $forumHandler->delete($forumObject);
            $forumHandler->synchronization($forum_dest);
            unset($forum_dest);
            redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_MSG_FORUM_MERGED);
        } else {
            $box = '<select name="dest_forum">';
            $box .= '<option value="0" selected>' . _SELECT . '</option>';
            $box .= newbbForumSelectBox([$forum_id], 'all');
            $box .= '</select>';

            echo "<table width='100%' border='0' cellspacing='1' class='outer'><tr><td class='odd'>";
            echo '<form action="' . safeStr(xoops_getenv('SCRIPT_NAME')) . '" method="post" name="forummove" id="forummove">';
            echo $GLOBALS['xoopsSecurity']->getTokenHTML();
            echo '<input type="hidden" name="op" value="mergeforum">';
            echo '<input type="hidden" name="forum" value="' . safeInt($forum_id) . '">';
            echo '<table border="0" cellpadding="1" cellspacing="0" align="center" valign="top" width="95%"><tr>';
            echo '<td class="bg2" align="center"><strong>' . _AM_NEWBB_MERGETHISFORUM . '</strong></td>';
            echo '</tr>';
            echo '<tr><td class="bg1" align="center">' . _AM_NEWBB_MERGETO_FORUM . '</td></tr>';
            echo '<tr><td class="bg1" align="center">' . $box . '</td></tr>';
            echo '<tr><td align="center"><input type="submit" name="save" value="' . _GO . '" class="button"></td></tr>';
            echo '</form></table>';
            echo '</td></tr></table>';
        }
        break;

    case 'save':
        Utility::requireFormToken();
        Utility::cleanCache();
        /** @var \XoopsModules\Newbb\Forum|null $forumObject */
        $forumObject = $forum_id ? $forumHandler->get($forum_id) : $forumHandler->create();
        if (!$forumObject instanceof \XoopsModules\Newbb\Forum) {
            redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_FORUM_ERROR);
        }
        $message = $forum_id ? _AM_NEWBB_FORUMUPDATE : _AM_NEWBB_FORUMCREATED;

        $forumObject->setVar('forum_name', Request::getString('forum_name', '', 'POST'));
        $forumObject->setVar('forum_desc', Request::getString('forum_desc', '', 'POST'));
        $forumObject->setVar('forum_order', Request::getInt('forum_order', 0, 'POST'));
        $forumObject->setVar('forum_moderator', Request::getArray('forum_moderator', [], 'POST'));
        $forumObject->setVar('parent_forum', Request::getInt('parent_forum', 0, 'POST'));
        $forumObject->setVar('attach_maxkb', Request::getInt('attach_maxkb', 0, 'POST'));
        $forumObject->setVar('attach_ext', Request::getString('attach_ext', '', 'POST'));
        $forumObject->setVar('hot_threshold', Request::getInt('hot_threshold', 0, 'POST'));
        if (Request::getInt('parent_forum', 0, 'POST')) {
            /** @var \XoopsModules\Newbb\Forum|null $parentObject */
            $parentObject = $forumHandler->get(Request::getInt('parent_forum', 0, 'POST'));
            $cat_id       = ($parentObject instanceof \XoopsModules\Newbb\Forum)
                ? safeInt($parentObject->getVar('cat_id'))
                : 0;
        } else {
            $cat_id = Request::getInt('cat_id', 0, 'POST');
        }
        $forumObject->setVar('cat_id', safeInt($cat_id));

        if ($forumHandler->insert($forumObject)) {
            if (Request::getInt('perm_template', 0, 'POST')) {
                $perm_template = (array)$permHandler->getTemplate();
                /** @var \XoopsMemberHandler $memberHandler */
                $memberHandler = xoops_getHandler('member');
                /** @var array<int, string> $glist */
                $glist    = (array)$memberHandler->getGroupList();
                $perms    = (array)$permHandler->getValidForumPerms(true);
                $moduleId = ($xoopsModule instanceof \XoopsModule)
                    ? safeInt($xoopsModule->getVar('mid'))
                    : 0;
                foreach (array_keys($glist) as $group) {
                    if (!isset($perm_template[$group]) || !is_array($perm_template[$group])) {
                        $perm_template[$group] = [];
                    }
                    foreach ($perms as $perm) {
                        $perm = safeStr($perm);
                        $ids  = $permHandler->getItemIds($perm, safeInt($group), $moduleId);
                        if (!in_array(safeInt($forumObject->getVar('forum_id')), $ids, true)) {
                            if (empty($perm_template[$group][$perm])) {
                                $permHandler->deleteRight($perm, safeInt($forumObject->getVar('forum_id')), safeInt($group), null);
                            } else {
                                $permHandler->addRight($perm, safeInt($forumObject->getVar('forum_id')), safeInt($group), $moduleId);
                            }
                        }
                    }
                }
            }
            redirectAndExit('admin_forum_manager.php', 2, safeStr($message));
        } else {
            redirectAndExit('admin_forum_manager.php?op=mod&forum=' . safeInt($forumObject->getVar('forum_id')), 2, _AM_NEWBB_FORUM_ERROR);
        }
    // No further code after redirectAndExit

    case 'mod':
        /** @var \XoopsModules\Newbb\Forum|null $forumObject */
        $forumObject = $forumHandler->get($forum_id);
        if (!$forumObject instanceof \XoopsModules\Newbb\Forum) {
            redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_FORUM_ERROR);
        }
        require_once $xoops->path('modules/' . $dirname . '/include/form.forum.php');
        break;

    case 'del':
        if (1 !== Request::getInt('confirm', 0, 'POST')) {
            xoops_confirm(
                ['op' => 'del', 'forum' => Request::getInt('forum', 0, 'GET'), 'confirm' => 1],
                'admin_forum_manager.php',
                _AM_NEWBB_TWDAFAP
            );
            break;
        }
        /** @var \XoopsModules\Newbb\Forum|null $forumObject */
        Utility::requireFormToken();
        Utility::cleanCache();
        $forumObject = $forumHandler->get(Request::getInt('forum', 0, 'POST'));
        if ($forumObject instanceof \XoopsModules\Newbb\Forum) {
            $forumHandler->delete($forumObject);
            redirectAndExit('admin_forum_manager.php?op=manage', 1, _AM_NEWBB_FORUMREMOVED);
        } else {
            redirectAndExit('admin_forum_manager.php?op=manage', 2, _AM_NEWBB_FORUM_ERROR);
        }
    // No code below, as redirectAndExit terminates execution.

    case 'addforum':
        echo '<br>';
        $parent_forum = Request::getInt('forum', 0, 'GET');
        $cat_id       = Request::getInt('cat_id', 0, 'GET');
        if (!$parent_forum && !$cat_id) {
            break;
        }
        $forumObject = $forumHandler->create();
        $forumObject->setVar('parent_forum', $parent_forum);
        $forumObject->setVar('cat_id', $cat_id);
        require_once $xoops->path('modules/' . $dirname . '/include/form.forum.php');
        break;

    default:
        $criteriaCategory = new \CriteriaCompo(new \Criteria('cat_id'));
        $criteriaCategory->setSort('cat_order');
        $categories = $categoryHandler->getList($criteriaCategory);

        if (0 === count($categories)) {
            redirect_header('admin_cat_manager.php', 2, _AM_NEWBB_CREATENEWCATEGORY);
            exit;
        }

        $echo = $adminObject->displayNavigation(basename(__FILE__));
        $echo .= "<table width='100%' border='0' cellspacing='1' class='outer'><tr><td class='odd'>";
        $echo .= "<table border='0' cellpadding='4' cellspacing='1' width='100%' class='outer'>";
        $echo .= "<tr align='center'>";
        $echo .= "<th class='bg3' colspan='2'>" . _AM_NEWBB_NAME . '</th>';
        $echo .= "<th class='bg3'>" . _AM_NEWBB_EDIT . '</th>';
        $echo .= "<th class='bg3'>" . _AM_NEWBB_DELETE . '</th>';
        $echo .= "<th class='bg3'>" . _AM_NEWBB_ADD . '</th>';
        $echo .= "<th class='bg3'>" . _AM_NEWBB_MOVE . '</th>';
        $echo .= "<th class='bg3'>" . _AM_NEWBB_MERGE . '</th>';
        $echo .= '</tr>';

        // Build the forum tree for ALL categories at once
        $forums = $forumHandler->getTree(array_map('intval', array_keys($categories)), 0, 'all');

        foreach (array_keys($categories) as $c) {
            //            $cat_id   = safeStr($c);
            $cat_id   = (string)$c;
            $category = $categories[$c];
            //            $categoryName = is_string($category) ? $category : (string)$category;
            $categoryName = htmlspecialchars((string)$category, ENT_QUOTES);

            $cat_link       = '<a href="' . XOOPS_URL . '/modules/' . $dirname . '/index.php?viewcat=' . $cat_id . '">' . $categoryName . '</a>';
            $cat_edit_link  = adminLink("admin_cat_manager.php?op=mod&cat_id=$cat_id", 'admin_edit', _EDIT);
            $cat_del_link   = adminLink("admin_cat_manager.php?op=del&cat_id=$cat_id", 'admin_delete', _DELETE);
            $forum_add_link = adminLink("admin_cat_manager.php?op=addforum&cat_id=$cat_id", 'new_forum');

            $echo .= "<tr class='even' align='left'>";
            $echo .= "<td width='100%' colspan='2'><strong>{$cat_link}</strong></td>";
            $echo .= "<td align='center'>{$cat_edit_link}</td>";
            $echo .= "<td align='center'>{$cat_del_link}</td>";
            $echo .= "<td align='center'>{$forum_add_link}</td>";
            $echo .= '<td></td>';
            $echo .= '<td></td>';
            $echo .= '</tr>';

            // If there are no forums for this category in the tree, skip
            if (!isset($forums[$c])) {
                continue;
            }

            $i = 0;
            // Loop through all forums for category $c
            foreach ($forums[$c] as $f => $forum) {
                $prefix       = safeStr(($forum['prefix'] ?? ''));
                $forumName    = htmlspecialchars(safeStr($forum['forum_name'] ?? ''), ENT_QUOTES); // Get name, ensure string, handle potential null, then escape

                $f_link       = $prefix . '<a href="' . XOOPS_URL . '/modules/' . $dirname . '/viewforum.php?forum=' . $f . '">' . $forumName . '</a>';
                $f_edit_link  = adminLink("admin_forum_manager.php?op=mod&forum=$f", 'admin_edit', _AM_NEWBB_EDIT);
                $f_del_link  = adminLink("admin_forum_manager.php?op=del&forum=$f", 'admin_delete', _AM_NEWBB_DELETE);
                $sf_add_link  = adminLink("admin_forum_manager.php?op=addforum&cat_id=$cat_id&forum=$f", 'new_forum', _AM_NEWBB_CREATEFORUM);
                $f_move_link  = adminLink("admin_forum_manager.php?op=moveforum&forum=$f", 'admin_move', _AM_NEWBB_MOVE);
                $f_merge_link  = adminLink("admin_forum_manager.php?op=mergeforum&forum=$f", 'admin_merge', _AM_NEWBB_MERGE);

                $class = (($i++) % 2) ? 'odd' : 'even';
                $echo  .= "<tr class='" . $class . "' align='left'><td></td>";
                $echo  .= "<td><strong>{$f_link}</strong></td>";
                $echo  .= "<td align='center'>{$f_edit_link}</td>";
                $echo  .= "<td align='center'>{$f_del_link}</td>";
                $echo  .= "<td align='center'>{$sf_add_link}</td>";
                $echo  .= "<td align='center'>{$f_move_link}</td>";
                $echo  .= "<td align='center'>{$f_merge_link}</td>";
                $echo  .= '</tr>';
            }
        }
        unset($forums, $categories);

        $echo .= '</table>';
        $echo .= '</td></tr></table>';
        $echo .= '<fieldset>';
        $echo .= '<legend> ' . _MI_NEWBB_ADMENU_FORUM . ' </legend>';
        $echo .= _AM_NEWBB_HELP_FORUM_TAB;
        $echo .= "<br>" . safeStr(newbbDisplayImage('admin_edit', _EDIT)) . " - " . _EDIT;
        $echo .= "<br>" . safeStr(newbbDisplayImage('admin_delete', _DELETE)) . " - " . _DELETE;
        $echo .= "<br>" . safeStr(newbbDisplayImage('new_forum', _AM_NEWBB_CREATEFORUM)) . " - " . _AM_NEWBB_CREATEFORUM;
        $echo .= "<br>" . safeStr(newbbDisplayImage('admin_move', _AM_NEWBB_MOVE)) . " - " . _AM_NEWBB_MOVE;
        $echo .= "<br>" . safeStr(newbbDisplayImage('admin_merge', _AM_NEWBB_MERGE)) . " - " . _AM_NEWBB_MERGE;
        $echo .= '</fieldset>';
        echo $echo;
        break;
}

require_once __DIR__ . '/admin_footer.php';
