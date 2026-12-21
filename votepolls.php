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

//  ------------------------------------------------------------------------ //

use Xmf\Request;
use XoopsModules\Newbb\{
    Constants,
    Helper,
    TopicHandler
};

use XoopsModules\Xoopspoll;
//use XoopsModules\Xoopspoll\{
//    Constants as PollConstants,
////    Helper as PollHelper,
//    Log,
//    Utility as PollUtility
//};

require_once __DIR__ . '/header.php';
$poll_id  = Request::getInt('poll_id', Request::getInt('poll_id', 0, 'POST'), 'GET');
$topic_id = Request::getInt('topic_id', Request::getInt('topic_id', 0, 'POST'), 'GET');
$forum    = Request::getInt('forum', Request::getInt('forum', 0, 'POST'), 'GET');

/** @var Newbb\TopicHandler $topicHandler */
//$topicHandler = \XoopsModules\Newbb\Helper::getInstance()->getHandler('Topic');
$topicObject = $topicHandler->get($topic_id);
if (!$topicHandler->getPermission($topicObject->getVar('forum_id'), $topicObject->getVar('topic_status'), 'vote')) {
    redirect_header(Request::getString('HTTP_REFERER', '', 'SERVER'), 2, _NOPERM);
}

$optionIds = array_values(
    array_filter(array_map('intval', Request::getArray('option_id', [], 'POST')), static fn (int $id): bool => $id > 0)
);
$url       = null;
if ([] === $optionIds) {
    // irmtfan - add error message - simple url
    redirect_header(XOOPS_URL . "/modules/newbb/viewtopic.php?topic_id={$topic_id}", 1, _MD_NEWBB_POLL_NOOPTION);
}
if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !$GLOBALS['xoopsSecurity']->check()) {
    redirect_header(XOOPS_URL . "/modules/newbb/viewtopic.php?topic_id={$topic_id}", 2, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
}
// the poll must be the one attached to this topic
if ($poll_id < 1 || $poll_id !== (int)$topicObject->getVar('poll_id')) {
    redirect_header(XOOPS_URL . "/modules/newbb/viewtopic.php?topic_id={$topic_id}", 2, _NOPERM);
}
// poll module
$pollModuleHandler = $moduleHandler->getByDirname($GLOBALS['xoopsModuleConfig']['poll_module']);
if (\XoopsModules\Newbb\Utility::isPollModuleSupported($pollModuleHandler)) {
    xoops_load('constants', $GLOBALS['xoopsModuleConfig']['poll_module']);
    xoops_loadLanguage('main', $GLOBALS['xoopsModuleConfig']['poll_module']);

    /** @var \XoopsModules\Xoopspoll\PollHandler $pollHandler */
    $pollHandler = Xoopspoll\Helper::getInstance()->getHandler('Poll');
    /** @var \XoopsModules\Xoopspoll\LogHandler $logHandler */
    $logHandler = Xoopspoll\Helper::getInstance()->getHandler('Log');
    /** @var \XoopsModules\Xoopspoll\Poll $pollObject */
    $pollObject = $pollHandler->get($poll_id);
} else {
    redirect_header(Request::getString('HTTP_REFERER', '', 'SERVER'), 2, _MD_NEWBB_POLLMODULE_ERROR);
}

$mail_author = false;
if (is_object($pollObject)) {
    $optionId = $pollObject->getVar('multiple') ? $optionIds : $optionIds[0];
    if ($pollObject->hasExpired()) {
        /* poll has expired so just show the results */
        $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_SORRYEXPIRED');
    } else {
        $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_MUSTLOGIN');
        //@todo:: add $url to all redirects
        //            $url = $GLOBALS['xoops']->buildUrl("index.php", array('poll_id' => $poll_id));
        if ($pollObject->isAllowedToVote()) {
            $thisVoter     = is_object($GLOBALS['xoopsUser']) ? (int)$GLOBALS['xoopsUser']->getVar('uid') : 0;
            $votedThisPoll = $logHandler->hasVoted($poll_id, (string)xoops_getenv('REMOTE_ADDR'), $thisVoter);
            $voteTime      = time();
            if (!$votedThisPoll) {
                /* user that hasn't voted before in this poll or module preferences allow it */
                if ($pollObject->vote($optionId, (string)xoops_getenv('REMOTE_ADDR'), $voteTime)) {
                    if (!$pollHandler->updateCount($pollObject)) { // update the count and save in db
                        echo $pollObject->getHtmlErrors();
                        exit();
                    }
                    $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_THANKSFORVOTE');
                } else {
                    /* there was a problem registering the vote */
                    redirect_header($GLOBALS['xoops']->buildUrl('index.php', ['poll_id' => $poll_id]), Constants::REDIRECT_DELAY_MEDIUM, constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_VOTE_ERROR'));
                }
            } else {
                $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_ALREADYVOTED');
            }
            /* set anon user vote (and the time they voted) */
            if (!is_object($GLOBALS['xoopsUser'])) {
                Xoopspoll\Utility::setVoteCookie($poll_id, (string)$voteTime, 0);
            }
        } else {
            $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_CANNOTVOTE');
        }
    }
} else {
    $msg = constant('_MD_' . \mb_strtoupper((string) $GLOBALS['xoopsModuleConfig']['poll_module']) . '_ERROR_INVALID_POLLID');
}
if (null !== $url) {
    redirect_header($url, Constants::REDIRECT_DELAY_MEDIUM, $msg);
} else {
    redirect_header($GLOBALS['xoops']->buildUrl('viewtopic.php', ['topic_id' => $topic_id]), Constants::REDIRECT_DELAY_MEDIUM, $msg);
}
