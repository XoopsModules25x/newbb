<?php declare(strict_types=1);

namespace XoopsModules\Newbb;

/**
 * NewBB,  the forum module for XOOPS project
 *
 * @copyright      2000-2026 XOOPS Project (https://xoops.org)
 * @license        GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author         Taiwen Jiang (phppp or D.J.) <phppp@users.sourceforge.net>
 * @since          4.00
 */

use Xmf\IPAddress;
use Xmf\Yaml;
use XoopsModules\Newbb;

//defined("NEWBB_HANDLER_PERMISSION") || require_once __DIR__  .'/permission.php';
//define("NEWBB_HANDLER_PERMISSION_FORUM", 1);

if (\defined('FORUM_PERM_ITEMS') && \class_exists('ForumPermissionHandler')) {
    exit('access denied');
}
// irmtfan add pdf and print permissions.
\define('FORUM_PERM_ITEMS', 'access,view,post,reply,edit,delete,addpoll,vote,attach,noapprove,type,html,signature,pdf,print');

/**
 * Class PermissionForumHandler
 */
class PermissionForumHandler extends PermissionHandler
{
    protected $templateFilename;

    /**
     * @param \XoopsDatabase|null $db
     */
    public function __construct(?\XoopsDatabase $db = null)
    {
        //        $this->PermissionHandler($db);
        parent::__construct($db);
        $this->templateFilename = XOOPS_VAR_PATH . '/configs/newbb_permission_template.php';
    }

    /**
     * @param bool $fullname
     * @return array
     */
    public function getValidPerms($fullname = false)
    {
        static $validPerms = [];
        if (isset($validPerms[(int)$fullname])) {
            return $validPerms[(int)$fullname];
        }
        $items = \array_filter(\array_map('\trim', \explode(',', \FORUM_PERM_ITEMS)));
        if (!empty($fullname)) {
            foreach (\array_keys($items) as $key) {
                $items[$key] = 'forum_' . $items[$key];
            }
        }
        $validPerms[(int)$fullname] = $items;

        return $items;
    }

    /**
     * @param        $mid
     * @param int    $id
     * @return array
     */
    public function getValidItems($mid, $id = 0)
    {
        static $suspension = [];
        $full_items = [];
        if (empty($mid)) {
            return $full_items;
        }

        require_once \dirname(__DIR__) . '/include/functions.user.php';
        $uid = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->getVar('uid') : 0;
        $ip  = IPAddress::fromRequest()->asReadable();
        if (!empty($GLOBALS['xoopsModuleConfig']['enable_usermoderate']) && !isset($suspension[$uid][$id])
            && !\newbbIsAdmin($id)) {
            /** @var Newbb\ModerateHandler $moderateHandler */
            $moderateHandler = Helper::getInstance()->getHandler('Moderate');
            if ($moderateHandler->verifyUser($uid, '', $id)) {
                $suspension[$uid][$ip][$id] = 0;
            } else {
                $suspension[$uid][$ip][$id] = 1;
            }
        }

        $items = $this->getValidPerms();
        foreach ($items as $item) {
            /* skip access for suspended users */
            //if ( !empty($suspension[$uid][$ip][$id]) && in_array($item, array("post", "reply", "edit", "delete", "addpoll", "vote", "attach", "noapprove", "type")) ) continue;
            if (!empty($suspension[$uid][$ip][$id])) {
                continue;
            }
            $full_items[] = "'forum_{$item}'";
        }

        return $full_items;
    }

    /*
    * Returns permissions for a certain type
    *
    * @param int $id id of the item (forum, topic or possibly post) to get permissions for
    *
    * @return array
    */

    /**
     * @param int|array $id
     * @return bool|array
     */
    public function getPermissions($id = 0)
    {
        $permissions = [];
        if (\is_object($GLOBALS['xoopsModule']) && 'newbb' === $GLOBALS['xoopsModule']->getVar('dirname')) {
            $modid = $GLOBALS['xoopsModule']->getVar('mid');
        } else {
            /** @var \XoopsModuleHandler $moduleHandler */
            $moduleHandler = xoops_getHandler('module');
            $xoopsNewBB    = $moduleHandler->getByDirname('newbb');
            $modid         = $xoopsNewBB->getVar('mid');
            unset($xoopsNewBB);
        }

        // Get user's groups
        $groups = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->getGroups() : [XOOPS_GROUP_ANONYMOUS];
        // Create string of groupid's separated by commas, inserted in a set of brackets
        if (\count($groups) < 1) {
            return false;
        }
        // Create criteria for getting only the permissions regarding this module and this user's groups
        $criteria = new \CriteriaCompo(new \Criteria('gperm_modid', $modid));
        $criteria->add(new \Criteria('gperm_groupid', array_map('intval', $groups), 'IN'));
        if ($id) {
            if (\is_array($id)) {
                $criteria->add(new \Criteria('gperm_itemid', array_map('intval', $id), 'IN'));
            } else {
                $criteria->add(new \Criteria('gperm_itemid', (int)$id));
            }
        }
        // Add criteria for gpermnames
        $criteria->add(new \Criteria('gperm_name', array_values($this->getValidItems($modid, $id)), 'IN'));
        // Get all permission objects in this module and for this user's groups
        $userpermissions = $this->getObjects($criteria, true);

        // Set the granted permissions to 1
        foreach ($userpermissions as $gperm_id => $gperm) {
            $permissions[$gperm->getVar('gperm_itemid')][$gperm->getVar('gperm_name')] = 1;
        }
        $userpermissions = null;
        unset($userpermissions);

        // Return the permission array
        return $permissions;
    }

    /**
     * @param Forum|int $forum
     * @param bool      $topic_locked
     * @param bool      $isAdmin
     * @return array
     */
    #[\Override]
    public function getPermissionTable($forum = 0, $topic_locked = false, $isAdmin = false)
    {
        $perm = [];

        $forumId = $forum;
        if (\is_object($forum)) {
            $forumId = $forum->getVar('forum_id');
        }

        $permission_set = $this->getPermissions($forumId);

        $permItems = $this->getValidPerms();
        foreach ($permItems as $item) {
            if ('access' === $item) {
                continue;
            }
            if ($isAdmin
                || (isset($permission_set[$forumId]['forum_' . $item])
                    && (!$topic_locked
                        || 'view' === $item))) {
                $perm[] = \constant('_MD_NEWBB_CAN_' . \mb_strtoupper((string) $item));
            } else {
                $perm[] = \constant('_MD_NEWBB_CANNOT_' . \mb_strtoupper((string) $item));
            }
        }

        return $perm;
    }

    /**
     * @param $forum_id
     * @return bool
     */
    #[\Override]
    public function deleteByForum($forum_id)
    {
        $forum_id = (int)$forum_id;
        if (empty($forum_id)) {
            return false;
        }
        /** @var \XoopsGroupPermHandler $grouppermHandler */
        $grouppermHandler = xoops_getHandler('groupperm');
        $criteria         = new \CriteriaCompo(new \Criteria('gperm_modid', $GLOBALS['xoopsModule']->getVar('mid')));
        $items            = $this->getValidPerms(true);
        $criteria->add(new \Criteria('gperm_name', array_values($items), 'IN'));
        $criteria->add(new \Criteria('gperm_itemid', $forum_id));

        return $grouppermHandler->deleteAll($criteria);
    }

    /**
     * @param       $forum
     * @param int   $mid
     * @return bool
     */
    #[\Override]
    public function applyTemplate($forum, $mid = 0)
    {
        if (!$perm_template = $this->getTemplate()) {
            return false;
        }

        if (empty($mid)) {
            if (\is_object($GLOBALS['xoopsModule']) && 'newbb' === $GLOBALS['xoopsModule']->getVar('dirname')) {
                $mid = $GLOBALS['xoopsModule']->getVar('mid');
            } else {
                /** @var \XoopsModuleHandler $moduleHandler */
                $moduleHandler = xoops_getHandler('module');
                $newbb         = $moduleHandler->getByDirname('newbb');
                $mid           = $newbb->getVar('mid');
                unset($newbb);
            }
        }

        /** @var \XoopsMemberHandler $memberHandler */
        $memberHandler = xoops_getHandler('member');
        $glist         = $memberHandler->getGroupList();
        $perms         = $this->getValidPerms(true);
        foreach (\array_keys($glist) as $group) {
            foreach ($perms as $perm) {
                if (!empty($perm_template[$group][$perm])) {
                    $this->validateRight($perm, $forum, $group, $mid);
                } else {
                    $this->deleteRight($perm, $forum, $group, $mid);
                }
            }
        }

        return true;
    }

    private function hasSavedTemplate(): bool
    {
        return \file_exists($this->templateFilename) || \is_link($this->templateFilename);
    }

    public function grantStarterGuestAccess(int $forumId, int $moduleId): void
    {
        if ($this->hasSavedTemplate()) {
            return;
        }

        foreach (['forum_access', 'forum_view'] as $right) {
            $this->validateRight($right, $forumId, XOOPS_GROUP_ANONYMOUS, $moduleId);
        }
    }

    public function getTemplateNotice(): ?string
    {
        if ($this->hasSavedTemplate()) {
            return null;
        }

        $url  = XOOPS_URL . '/modules/newbb/admin/admin_permissions.php?action=template';
        $link = '<a href="' . \htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">'
            . \htmlspecialchars(_AM_NEWBB_PERM_TEMPLATE, ENT_QUOTES, 'UTF-8') . '</a>';

        // Older translations still offer the template link.
        return \defined('_AM_NEWBB_PERM_TEMPLATE_UNSET')
            ? \htmlspecialchars(_AM_NEWBB_PERM_TEMPLATE_UNSET, ENT_QUOTES, 'UTF-8') . ' ' . $link
            : $link;
    }

    /**
     * @return array|false
     */
    #[\Override]
    public function getTemplate()
    {
        // A saved template replaces all defaults, including groups it omits.
        if ($this->hasSavedTemplate()) {
            return Yaml::readWrapped($this->templateFilename);
        }

        return [
            XOOPS_GROUP_ADMIN => \array_fill_keys($this->getValidPerms(true), 1),
            XOOPS_GROUP_USERS => \array_fill_keys([
                'forum_access', 'forum_view', 'forum_post', 'forum_reply', 'forum_edit',
                'forum_vote', 'forum_attach', 'forum_signature', 'forum_print', 'forum_noapprove',
            ], 1),
        ];
    }

    /**
     * @param array $perms
     * @return bool|int
     */
    #[\Override]
    public function setTemplate($perms)
    {
        return Yaml::saveWrapped($perms, $this->templateFilename);
    }
}
