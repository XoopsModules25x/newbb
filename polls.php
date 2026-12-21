<?php declare(strict_types=1);

/**
 * Newbb module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       2000-2026 XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @since           4.0
 * @author          Taiwen Jiang <phppp@users.sourceforge.net>
 */

use Xmf\Request;
use XoopsModules\Newbb\{
    Helper,
    TopicHandler,
    ForumHandler
};
use XoopsModules\Xoopspoll\{
    Constants as PollConstants,
    Helper as PollHelper
};

/** @var TopicHandler $topicHandler */
/** @var ForumHandler $forumHandler */

// rewrite by irmtfan and zyspec to accept xoopspoll 1.4 and all old xoopspoll and umfrage versions and all clones

global $xoopsModule;

require_once __DIR__ . '/header.php';
require_once $GLOBALS['xoops']->path('class/xoopsformloader.php');
require_once $GLOBALS['xoops']->path('class/xoopslists.php');
require_once $GLOBALS['xoops']->path('kernel/block.php');
xoops_load('XoopsLocal');

$pollHelper = PollHelper::getInstance();

$op      = 'add';
$goodOps = [
    'add',
    'save',
    'edit',
    'update',
    'addmore',
    'savemore',
    'delete',
    'delete_ok',
    'restart',
    'restart_ok',
    'log',
];
$op      = $_REQUEST['op'] ?? 'add';
$op      = (!in_array($op, $goodOps, true)) ? 'add' : $op;

$poll_id  = Request::getInt('poll_id', Request::getInt('poll_id', 0, 'GET'), 'POST');
$topic_id = Request::getInt('topic_id', Request::getInt('topic_id', 0, 'GET'), 'POST');

// deal with permissions

$topicHandler = Helper::getInstance()->getHandler('Topic');
$topicObject  = $topicHandler->get($topic_id);
// topic exist
if (is_object($topicObject)) {
    $forum_id = $topicObject->getVar('forum_id');
} else {
    redirect_header(XOOPS_URL . '/index.php', 2, _MD_NEWBB_POLLMODULE_ERROR . ': ' . _MD_NEWBB_FORUMNOEXIST);
}
// forum access permission
$forumHandler = Helper::getInstance()->getHandler('Forum');
$forumObject  = $forumHandler->get($forum_id);
if (!$forumHandler->getPermission($forumObject)) {
    redirect_header(XOOPS_URL . '/index.php', 2, _MD_NEWBB_NORIGHTTOACCESS);
}
// topic view permission
if (!$topicHandler->getPermission($forumObject, $topicObject->getVar('topic_status'), 'view')) {
    redirect_header('viewforum.php?forum=' . $forum_id, 2, _MD_NEWBB_NORIGHTTOVIEW);
}
// poll module
/** @var \XoopsModuleHandler $moduleHandler */
$moduleHandler     = xoops_getHandler('module');
$pollModuleHandler = $moduleHandler->getByDirname($GLOBALS['xoopsModuleConfig']['poll_module']);
if (\XoopsModules\Newbb\Utility::isPollModuleSupported($pollModuleHandler)) {
    /** @var \XoopsModules\Xoopspoll\PollHandler $pollHandler */
    $pollHandler = $pollHelper->getHandler('Poll');
    /** @var \XoopsModules\Xoopspoll\Poll $pollObject */
    $pollObject = $pollHandler->get($poll_id); // will create new poll, if poll_id = 0
} else {
    // irmtfan - issue with javascript:history.go(-1)
    redirect_header(Request::getString('HTTP_REFERER', '', 'SERVER'), 2, _MD_NEWBB_POLLMODULE_ERROR);
}
// include header
require_once XOOPS_ROOT_PATH . '/header.php';

// Creating or editing a poll always requires a logged-in user. Previously a
// non-object $xoopsUser skipped this whole block instead of being rejected, so a
// guest fell straight through to the 'add' branch below and reached
// XoopsPoll::renderForm(), which dereferences $GLOBALS['xoopsUser'] unconditionally.
if (!is_object($GLOBALS['xoopsUser'])) {
    redirect_header("viewtopic.php?topic_id={$topic_id}", 2, _NOPERM);
}

// no admin user permission
if (!newbbIsAdmin($forumObject)) {
    $perm = false;
    if ($topicHandler->getPermission($forumObject, $topicObject->getVar('topic_status'), 'addpoll')) {
        if (in_array($op, ['add', 'save', 'update'], true) && !$topicObject->getVar('topic_haspoll')
            && ($GLOBALS['xoopsUser']->getVar('uid') == $topicObject->getVar('topic_poster'))) {
            $perm = true;
        } elseif (!empty($poll_id) && ($GLOBALS['xoopsUser']->getVar('uid') == $pollObject->getVar('user_id'))) {
            $perm = true;
        }
    }
    if (!$perm) {
        redirect_header("viewtopic.php?topic_id={$topic_id}", 2, _NOPERM);
    }
}
switch ($op) {
    case 'add':
        echo '<h4>' . _MD_NEWBB_POLL_CREATNEWPOLL . "</h4>\n";
        $pollObject->renderForm(Request::getString('SCRIPT_NAME', '', 'SERVER'), 'post', ['topic_id' => $topic_id]);
        break; // op: add
    case 'edit':
        echo '<h4>' . _MD_NEWBB_POLL_EDITPOLL . "</h4>\n";
        $pollObject->renderForm(Request::getString('SCRIPT_NAME', '', 'SERVER'), 'post', ['topic_id' => $topic_id]);
        break; // op: edit
    case 'save':
    case 'update':
        // check security token
        if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header(Request::getString('SCRIPT_NAME', '', 'SERVER'), 2, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        /* make sure there's at least one option */
        $option_string = trim(implode('', array_map('strval', Request::getArray('option_text', [], 'POST'))));
        if ('' === $option_string) {
            redirect_header(Request::getString('HTTP_REFERER', '', 'SERVER'), 2, _MD_NEWBB_ERROROCCURED . ': ' . _MD_NEWBB_POLL_POLLOPTIONS . ' !');
        }

        /** @var \XoopsModules\Xoopspoll\OptionHandler $xpOptHandler */
        $xpOptHandler = $pollHelper->getHandler('Option');
        /** @var \XoopsModules\Xoopspoll\LogHandler $xpLogHandler */
        $xpLogHandler = $pollHelper->getHandler('Log');

        //            $xpOptHandler = xoops_getModuleHandler('option', $GLOBALS['xoopsModuleConfig']['poll_module']);
        //            $xpLogHandler = xoops_getModuleHandler('log', $GLOBALS['xoopsModuleConfig']['poll_module']);
        //            $classRequest = ucfirst($GLOBALS['xoopsModuleConfig']["poll_module"]) . "Request";
        //            $classConstants   = ucfirst($GLOBALS['xoopsModuleConfig']['poll_module']) . 'Constants';
        $notify           = Request::getInt('notify', PollConstants::NOTIFICATION_ENABLED, 'POST');
        $currentTimestamp = time();
        // the form shows times in the user's time zone
        $userTimezone     = (float)$GLOBALS['xoopsUser']->timezone();

        //$xuEndTimestamp   = method_exists('XoopsLocal', 'strtotime') ? XoopsLocal::strtotime(Request::getString('xu_end_time', null, 'POST'))
        //                                                             : strtotime(Request::getString('xu_end_time', null, 'POST'));
        $xuEndTimestamp = strtotime(Request::getString('xu_end_time', null, 'POST'));
        $endTimestamp   = (!Request::getString('xu_end_time', null, 'POST')) ? ($currentTimestamp + PollConstants::DEFAULT_POLL_DURATION) : userTimeToServerTime($xuEndTimestamp, $userTimezone);
        //$xuStartTimestamp = method_exists('XoopsLocal', 'strtotime') ? XoopsLocal::strtotime(Request::getString('xu_start_time', null, 'POST'))
        //                                                             : strtotime(Request::getString('xu_start_time', null, 'POST'));
        $xuStartTimestamp = strtotime(Request::getString('xu_start_time', null, 'POST'));
        $startTimestamp   = (!Request::getString('xu_start_time', null, 'POST')) ? ($endTimestamp - PollConstants::DEFAULT_POLL_DURATION) : userTimeToServerTime($xuStartTimestamp, $userTimezone);

        //  don't allow changing start time if there are votes in the log
        if (($startTimestamp < $pollObject->getVar('start_time'))
            && ($xpLogHandler->getTotalVotesByPollId($poll_id) > 0)) {
            $startTimestamp = $pollObject->getVar('start_time'); //don't change start time
        }

        $poll_vars = [
            'user_id'     => $pollObject->isNew() ? $GLOBALS['xoopsUser']->uid() : $pollObject->getVar('user_id'),
            'question'    => Request::getString('question', null, 'POST'),
            'description' => Request::getText('description', null, 'POST'),
            'mail_status' => (PollConstants::NOTIFICATION_ENABLED == $notify) ? PollConstants::POLL_NOT_MAILED : PollConstants::POLL_MAILED,
            'mail_voter'  => Request::getInt('mail_voter', PollConstants::NOT_MAIL_POLL_TO_VOTER, 'POST'),
            'start_time'  => $startTimestamp,
            'end_time'    => $endTimestamp,
            'display'     => Request::getInt('display', PollConstants::DO_NOT_DISPLAY_POLL_IN_BLOCK, 'POST'),
            'visibility'  => Request::getInt('visibility', PollConstants::HIDE_NEVER, 'POST'),
            'weight'      => Request::getInt('weight', PollConstants::DEFAULT_WEIGHT, 'POST'),
            'multiple'    => Request::getInt('multiple', PollConstants::NOT_MULTIPLE_SELECT_POLL, 'POST'),
            'multilimit'  => Request::getInt('multilimit', PollConstants::MULTIPLE_SELECT_LIMITLESS, 'POST'),
            'anonymous'   => Request::getInt('anonymous', PollConstants::ANONYMOUS_VOTING_DISALLOWED, 'POST'),
        ];
        $pollObject->setVars($poll_vars);
        $poll_id = $pollHandler->insert($pollObject);
        if (!$poll_id) {
            $err = $pollObject->getHtmlErrors();
            exit($err);
        }

        // now get the options
        $optionIdArray    = Request::getArray('option_id', [], 'POST');
        $optionIdArray    = array_map('\intval', $optionIdArray);
        $optionTextArray  = Request::getArray('option_text', [], 'POST');
        $optionColorArray = Request::getArray('option_color', [], 'POST');

        foreach ($optionIdArray as $key => $oId) {
            if (!empty($oId) && ($optionObject = $xpOptHandler->get($oId))) {
                // existing option object so need to update it
                $optionTextArray[$key] = trim((string) $optionTextArray[$key]);
                if ('' === $optionTextArray[$key]) {
                    // want to delete this option
                    if (false !== $xpOptHandler->delete($optionObject)) {
                        // now remove it from the log
                        $xpLogHandler->deleteByOptionId($optionObject->getVar('option_id'));
                        //update vote count in poll
                        $pollHandler->updateCount($pollObject);
                    } else {
                        xoops_error($xpLogHandler->getHtmlErrors());
                        break;
                    }
                } else {
                    $optionObject->setVar('option_text', $optionTextArray[$key]);
                    $optionObject->setVar('option_color', $optionColorArray[$key]);
                    $optionObject->setVar('poll_id', $poll_id);
                    $xpOptHandler->insert($optionObject);
                }
            } else {
                // new option object
                $optionObject          = $xpOptHandler->create();
                $optionTextArray[$key] = trim((string) $optionTextArray[$key]);
                if ('' !== $optionTextArray[$key]) { // ignore if text is empty
                    $optionObject->setVar('option_text', $optionTextArray[$key]);
                    $optionObject->setVar('option_color', $optionColorArray[$key]);
                    $optionObject->setVar('poll_id', $poll_id);
                    $xpOptHandler->insert($optionObject);
                }
                unset($optionObject);
            }
        }

        // clear the template cache so changes take effect immediately
        require_once $GLOBALS['xoops']->path('class/template.php');
        xoops_template_clear_module_cache($GLOBALS['xoopsModule']->getVar('mid'));
        xoops_template_clear_module_cache($pollModuleHandler->getVar('mid'));

        // update topic to indicate it has a poll
        $topicObject->setVar('topic_haspoll', 1);
        $topicObject->setVar('poll_id', $pollObject->getVar('poll_id'));
        $success = $topicHandler->insert($topicObject);
        if ($success) {
            redirect_header("viewtopic.php?topic_id={$topic_id}", 2, _MD_NEWBB_POLL_DBUPDATED);
        } else {
            xoops_error($topicHandler->getHtmlErrors());
        }
        break; // op: save | update
    case 'addmore':
        $question = $pollObject->getVar('question');
        unset($pollObject);
        $poll_form = new \XoopsThemeForm(_MD_NEWBB_POLL_ADDMORE, 'poll_form', 'polls.php', 'post', true);
        $poll_form->addElement(new \XoopsFormLabel(_MD_NEWBB_POLL_POLLQUESTION, $question));
        $xpOptHandler = $pollHelper->getHandler('Option');
        // blank option fields: savemore adds every filled-in text as a new option
        $option_tray  = $xpOptHandler->renderOptionFormTray(0);

        $poll_form->addElement($option_tray);
        $poll_form->addElement(new \XoopsFormButtonTray('poll_submit', _SUBMIT, 'submit'));
        $poll_form->addElement(new \XoopsFormHidden('op', 'savemore'));
        $poll_form->addElement(new \XoopsFormHidden('topic_id', $topic_id));
        $poll_form->addElement(new \XoopsFormHidden('poll_id', $poll_id));

        echo '<h4>' . _MD_NEWBB_POLL_POLLCONF . "</h4>\n";
        $poll_form->display();
        break;
    case 'savemore':
        // check security token
        if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header(Request::getString('SCRIPT_NAME', '', 'SERVER'), 2, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }

        $option_text   = array_map('strval', Request::getArray('option_text', [], 'POST'));
        $option_string = trim(implode('', $option_text));
        if ('' === $option_string) {
            // irmtfan - issue with javascript:history.go(-1)
            redirect_header(Request::getString('HTTP_REFERER', '', 'SERVER'), 2, _MD_NEWBB_ERROROCCURED . ': ' . _MD_NEWBB_POLL_POLLOPTIONS . ' !');
        }
        $i            = 0;
        $option_color = Request::getArray('option_color', null, 'POST');
        foreach ($option_text as $optxt) {
            $optxt = trim($optxt);
            if ('' !== $optxt) {
                $xpOptHandler = $pollHelper->getHandler('Option');
                $optionObject = $xpOptHandler->create();
                $optionObject->setVar('option_text', $optxt);
                $optionObject->setVar('poll_id', $poll_id);
                $optionObject->setVar('option_color', $option_color[$i]);
                $xpOptHandler->insert($optionObject);

                unset($optionObject);
            }
            ++$i;
        }
        require_once $GLOBALS['xoops']->path('class/template.php');
        xoops_template_clear_module_cache($GLOBALS['xoopsModule']->getVar('mid'));
        xoops_template_clear_module_cache($pollModuleHandler->getVar('mid'));
        redirect_header("polls.php?op=edit&amp;poll_id={$poll_id}&amp;topic_id={$topic_id}", 2, _MD_NEWBB_POLL_DBUPDATED);
        break;
    case 'delete':
        echo '<h4>' . _MD_NEWBB_POLL_POLLCONF . "</h4>\n";
        xoops_confirm(['op' => 'delete_ok', 'topic_id' => $topic_id, 'poll_id' => $poll_id], 'polls.php', sprintf(_MD_NEWBB_POLL_RUSUREDEL, $pollObject->getVar('question')));
        break;
    case 'delete_ok':
        // check security token
        if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header(Request::getString('SCRIPT_NAME', '', 'SERVER'), 2, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        //try and delete the poll
        $status = $pollHandler->delete($pollObject);
        if (false !== $status) {
            $xpOptHandler = $pollHelper->getHandler('Option');
            $xpLogHandler = $pollHelper->getHandler('Log');
            $xpOptHandler->deleteByPollId($poll_id);
            $xpLogHandler->deleteByPollId($poll_id);
        } else {
            $msg = $pollHandler->getHtmlErrors();
        }

        if (false !== $status) {
            require_once $GLOBALS['xoops']->path('class/template.php');
            xoops_template_clear_module_cache($xoopsModule->getVar('mid'));
            xoops_template_clear_module_cache($pollModuleHandler->getVar('mid'));
            // delete comments for this poll
            xoops_comment_delete($xoopsModule->getVar('mid'), $poll_id);

            $topicObject->setVar('votes', 0); // not sure why we want to clear votes too... but I left it alone
            $topicObject->setVar('topic_haspoll', 0);
            $topicObject->setVar('poll_id', 0);
            $success = $topicHandler->insert($topicObject);
            if (!$success) {
                xoops_error($topicHandler->getHtmlErrors());
                break;
            }
        } else {
            xoops_error($msg);
            break;
        }
        redirect_header(XOOPS_URL . "/modules/newbb/viewtopic.php?topic_id={$topic_id}", 1, _MD_NEWBB_POLL_DBUPDATED);
        break;
    case 'restart':
        $default_poll_duration = PollConstants::DEFAULT_POLL_DURATION;

        $poll_form   = new \XoopsThemeForm(_MD_NEWBB_POLL_RESTARTPOLL, 'poll_form', 'polls.php', 'post', true);
        $expire_text = new \XoopsFormText(
            _MD_NEWBB_POLL_EXPIRATION . '<br><small>' . _MD_NEWBB_POLL_FORMAT . '<br>' . sprintf(_MD_NEWBB_POLL_CURRENTTIME, formatTimestamp(time(), 'Y-m-d H:i:s')) . '<br>' . sprintf(
                _MD_NEWBB_POLL_EXPIREDAT,
                formatTimestamp($pollObject->getVar('end_time'), 'Y-m-d H:i:s')
            ) . '</small>',
            'end_time',
            20,
            19,
            formatTimestamp(time() + $default_poll_duration, 'Y-m-d H:i:s')
        );
        $poll_form->addElement($expire_text);
        $poll_form->addElement(new \XoopsFormRadioYN(_MD_NEWBB_POLL_NOTIFY, 'notify', 1));
        $poll_form->addElement(new \XoopsFormRadioYN(_MD_NEWBB_POLL_RESET, 'reset', 0));
        $poll_form->addElement(new \XoopsFormHidden('op', 'restart_ok'));
        $poll_form->addElement(new \XoopsFormHidden('topic_id', $topic_id));
        $poll_form->addElement(new \XoopsFormHidden('poll_id', $poll_id));
        $poll_form->addElement(new \XoopsFormButton('', 'poll_submit', _MD_NEWBB_POLL_RESTART, 'submit'));

        echo '<h4>' . _MD_NEWBB_POLL_POLLCONF . "</h4>\n";
        $poll_form->display();
        break;
    case 'restart_ok':
        // check security token
        if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header(Request::getString('SCRIPT_NAME', '', 'SERVER'), 2, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }

        $end_time = Request::getString('end_time', '', 'POST');
        if ('' !== $end_time) {
            $pollObject->setVar('end_time', userTimeToServerTime(strtotime($end_time), (float)$GLOBALS['xoopsUser']->timezone()));
        } else {
            $pollObject->setVar('end_time', time() + PollConstants::DEFAULT_POLL_DURATION);
        }

        $isNotify = Request::getInt('notify', 0, 'POST');
        if (!empty($isNotify) && ($pollObject->getVar('end_time') > time())) {
            // if notify, set mail status to "not mailed"
            $pollObject->setVar('mail_status', PollConstants::POLL_NOT_MAILED);
        } else {
            // if not notify, set mail status to already "mailed"
            $pollObject->setVar('mail_status', PollConstants::POLL_MAILED);
        }

        if (!$pollHandler->insert($pollObject)) {  // update the poll
            xoops_error($pollObject->getHtmlErrors());
            exit();
        }
        if (Request::getInt('reset', 0, 'POST')) { // reset all vote/voter counters
            /** @var \XoopsModules\Xoopspoll\OptionHandler $xpOptHandler */
            $xpOptHandler = $pollHelper->getHandler('Option');
            /** @var \XoopsModules\Xoopspoll\LogHandler $xpLogHandler */
            $xpLogHandler = $pollHelper->getHandler('Log');
            $xpLogHandler->deleteByPollId($poll_id);
            $xpOptHandler->resetCountByPollId($poll_id);
            $pollHandler->updateCount($pollObject);
        }

        require_once $GLOBALS['xoops']->path('class/template.php');
        xoops_template_clear_module_cache($xoopsModule->getVar('mid'));
        xoops_template_clear_module_cache($pollModuleHandler->getVar('mid'));
        redirect_header(XOOPS_URL . "/modules/newbb/viewtopic.php?topic_id={$topic_id}", 1, _MD_NEWBB_POLL_DBUPDATED);
        break;
    case 'log':
        $pollHelper->redirect("admin/main.php?op=log&amp;poll_id={$poll_id}", 2, _MD_NEWBB_POLL_VIEWLOG);

        break;
} // switch

// irmtfan move to footer.php
require_once __DIR__ . '/footer.php';
require_once XOOPS_ROOT_PATH . '/footer.php';
