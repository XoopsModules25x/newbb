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

use XoopsModules\Xoopspoll\{
    Poll
};

\defined('NEWBB_FUNCTIONS_INI') || require $GLOBALS['xoops']->path('modules/newbb/include/functions.ini.php');

/**
 * Class Topic
 */
class Topic extends \XoopsObject
{
    public int    $topic_id;
    public string $topic_title;
    public int    $topic_poster;
    public int    $topic_time;
    public int    $topic_views;
    public int    $topic_replies;
    public int    $topic_last_post_id;
    public int    $forum_id;
    public int    $topic_status;
    public int    $type_id;
    public int    $topic_sticky;
    public int    $topic_digest;
    public int    $digest_time;
    public int    $approved;
    public string $poster_name;
    public float  $rating;
    public int    $votes;
    public int    $topic_haspoll;
    public int    $poll_id;
    public string $topic_tags;

    public function __construct()
    {
        $this->initVar('topic_id', \XOBJ_DTYPE_INT);
        $this->initVar('topic_title', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('topic_poster', \XOBJ_DTYPE_INT);
        $this->initVar('topic_time', \XOBJ_DTYPE_INT);
        $this->initVar('topic_views', \XOBJ_DTYPE_INT);
        $this->initVar('topic_replies', \XOBJ_DTYPE_INT);
        $this->initVar('topic_last_post_id', \XOBJ_DTYPE_INT);
        $this->initVar('forum_id', \XOBJ_DTYPE_INT);
        $this->initVar('topic_status', \XOBJ_DTYPE_INT);
        $this->initVar('type_id', \XOBJ_DTYPE_INT);
        $this->initVar('topic_sticky', \XOBJ_DTYPE_INT);
        $this->initVar('topic_digest', \XOBJ_DTYPE_INT);
        $this->initVar('digest_time', \XOBJ_DTYPE_INT);
        $this->initVar('approved', \XOBJ_DTYPE_INT);
        $this->initVar('poster_name', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('rating', \XOBJ_DTYPE_OTHER);
        $this->initVar('votes', \XOBJ_DTYPE_INT);
        $this->initVar('topic_haspoll', \XOBJ_DTYPE_INT);
        $this->initVar('poll_id', \XOBJ_DTYPE_INT);
        $this->initVar('topic_tags', \XOBJ_DTYPE_SOURCE);
    }

    // irmtfan add LAST_INSERT_ID to enhance the mysql performances
    public function incrementCounter(): void
    {
        $sql = 'UPDATE ' . $GLOBALS['xoopsDB']->prefix('newbb_topics') . ' SET topic_views = LAST_INSERT_ID(topic_views + 1) WHERE topic_id =' . $this->getVar('topic_id');
        $GLOBALS['xoopsDB']->exec($sql);
    }

    /**
     * Create full title of the topic
     *
     * the title is composed of [type_name] if type_id is greater than 0 plus topic_title
     */
    public function getFullTitle()
    {
        $topic_title = $this->getVar('topic_title');
        if (!$this->getVar('type_id')) {
            return $topic_title;
        }
        $typeHandler = Helper::getInstance()->getHandler('Type');
        if (!$typeObject = $typeHandler->get($this->getVar('type_id'))) {
            return $topic_title;
        }

        require_once \dirname(__DIR__) . '/include/functions.topic.php';

        return \getTopicTitle($topic_title, $typeObject->getVar('type_name'), $typeObject->getVar('type_color'));
    }

    // START irmtfan add deletePoll function

    /**
     * delete a poll in database
     *
     * @param int $poll_id
     * @return bool
     */
    public function deletePoll($poll_id)
    {
        if (empty($poll_id)) {
            return false;
        }
        /** @var \XoopsModuleHandler $moduleHandler */
        $moduleHandler     = xoops_getHandler('module');
        $newbbConfig       = \newbbLoadConfig();
        $pollModuleHandler = $moduleHandler->getByDirname($newbbConfig['poll_module']);
        if (!Utility::isPollModuleSupported($pollModuleHandler)) {
            return false;
        }
        /** @var \XoopsModules\Xoopspoll\PollHandler $pollHandler */
        $pollHandler = Xoopspoll\Helper::getInstance()->getHandler('Poll');
        if (false !== $pollHandler->deleteAll(new \Criteria('poll_id', $poll_id, '='))) {
            /** @var \XoopsModules\Xoopspoll\OptionHandler $optionHandler */
            $optionHandler = \XoopsModules\Xoopspoll\Helper::getInstance()->getHandler('Option');
            $optionHandler->deleteAll(new \Criteria('poll_id', $poll_id, '='));
            /** @var \XoopsModules\Xoopspoll\LogHandler $logHandler */
            $logHandler = \XoopsModules\Xoopspoll\Helper::getInstance()->getHandler('Log');
            $logHandler->deleteAll(new \Criteria('poll_id', $poll_id, '='));
            \xoops_comment_delete($GLOBALS['xoopsModule']->getVar('mid'), $poll_id);
        }

        return true;
    }

    // END irmtfan add deletePoll function

    // START irmtfan add getPoll function

    /**
     * get a poll object from a poll module.
     * note: can be used to find if a poll exist in a module
     * @param int    $poll_id
     * @param string $pollModule dirname of the poll module
     * @return bool|\XoopsObject poll
     */
    public function getPoll($poll_id, $pollModule = null)
    {
        if (empty($poll_id)) {
            return false;
        }
        /** @var \XoopsModuleHandler $moduleHandler */
        $moduleHandler = xoops_getHandler('module');
        $newbbConfig   = \newbbLoadConfig();
        if (null !== $pollModule) {
            $newbbConfig['poll_module'] = $pollModule;
        }

        $pollModuleHandler = $moduleHandler->getByDirname($newbbConfig['poll_module']);
        if (!Utility::isPollModuleSupported($pollModuleHandler)) {
            return false;
        }
        $pollHandler = Xoopspoll\Helper::getInstance()->getHandler('Poll');
        $pollObject  = $pollHandler->get($poll_id);

        return $pollObject;
    }
    // END irmtfan add getPoll function
}
