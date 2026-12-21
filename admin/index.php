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

/**
 * @copyright    2000-2026 XOOPS Project (https://xoops.org)
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       Kazumi Ono (AKA onokazu) http://www.myweb.ne.jp/, https://xoops.org/, http://jp.xoops.org/
 * @author       XOOPS Development Team
 */

use Xmf\Request;
use Xoops\ModuleTools\Common\TestdataButtons;
use Xmf\Module\Admin;
use XoopsModules\Newbb\{
    Common\TestdataButtons as LocalTestdataButtons,
    Helper,
    Utility
};

/** @var Admin $adminObject */
/** @var Helper $helper */
/** @var Utility $utility */
require_once __DIR__ . '/admin_header.php';
//require_once  \dirname(__DIR__) . '/class/Utility.php';
require_once \dirname(__DIR__) . '/include/functions.stats.php';

$attach_path = $GLOBALS['xoops']->path($GLOBALS['xoopsModuleConfig']['dir_attachments'] . '/');
$thumb_path  = $attach_path . 'thumbs/';
$folder      = [$attach_path, $thumb_path];

$adminObject = Admin::getInstance();

/**
 * @param       $target
 * @param int   $mode
 * @return bool
 */
function newbb_admin_mkdir($target, $mode = 0777)
{
    $target = str_replace('..', '', $target);

    // https://www.php.net/manual/en/function.mkdir.php
    return is_dir($target) || (newbb_admin_mkdir(dirname($target), $mode) && (!is_dir($target) && !mkdir($target, $mode) && !is_dir($target)));
}

/**
 * @param       $target
 * @param int   $mode
 * @return bool
 */
function newbb_admin_chmod($target, $mode = 0777)
{
    $target = str_replace('..', '', $target);

    return @chmod($target, $mode);
}

/**
 * @return array
 */
function getPhpInfo($section = INFO_GENERAL)
{
    static $infoCache = [];

    if (!isset($infoCache[$section])) {
        ob_start();
        phpinfo($section);
        $infoCache[$section] = ob_get_clean();
    }

    return $infoCache[$section];
}

/**
 * @return array
 */
function newbb_getImageLibs()
{
    $imageLibs = [];

    // Check for GD library
    if (function_exists('gd_info')) {
        $tmpInfo         = gd_info();
        $imageLibs['gd'] = $tmpInfo['GD Version'];
    }

    $info = (array)getPhpInfo();

    // Check for ImageMagick
    if (1 == $GLOBALS['xoopsModuleConfig']['image_lib'] || 0 == $GLOBALS['xoopsModuleConfig']['image_lib']) {
        if (preg_match("/ImageMagick\s+([0-9\.]+)/i", implode(" ", $info), $matches)) {
            $imageLibs['imagemagick'] = $matches[1];
        }
    }

    // Check for NetPBM
    if (2 == $GLOBALS['xoopsModuleConfig']['image_lib'] || 0 == $GLOBALS['xoopsModuleConfig']['image_lib']) {
        if (preg_match("/netpbm\s+([0-9\.]+)/i", implode(" ", $info), $matches)) {
            $imageLibs['netpbm'] = $matches[1];
        }
    }

    return $imageLibs;
}


$op = Request::getCmd('op', Request::getCmd('op', '', 'GET'), 'POST');
if (in_array($op, ['hide_buttons', 'show_buttons'], true)) {
    if ('POST' !== Request::getMethod()) {
        xoops_cp_header();
        $label = $op === 'hide_buttons' ? _CO_NEWBB_HIDE_SAMPLEDATA_BUTTONS : _CO_NEWBB_SHOW_SAMPLEDATA_BUTTONS;
        xoops_confirm(['op' => $op], 'index.php', $label);
        require __DIR__ . '/admin_footer.php';
        return;
    }
    Utility::requireFormToken();
    if ('hide_buttons' === $op) {
        LocalTestdataButtons::hideButtons();
    } else {
        LocalTestdataButtons::showButtons();
    }
    return;
}
xoops_cp_header();

$imageLibs = newbb_getImageLibs();
/** @var \XoopsModuleHandler $moduleHandler */
$moduleHandler = xoops_getHandler('module');
///** @var Newbb\ReportHandler $reportHandler */
//$reportHandler = \XoopsModules\Newbb\Helper::getInstance()->getHandler('Report');

$isOK = false;
// START irmtfan add a poll_module config
//XOOPS_POLL
$xoopspoll = $moduleHandler->getByDirname($GLOBALS['xoopsModuleConfig']['poll_module']);
if (is_object($xoopspoll)) {
    $isOK = $xoopspoll->getVar('isactive');
}
// END irmtfan add a poll_module config

$memlimit_iniphp    = return_bytes(@ini_get('memory_limit'));
$postmaxsize_iniphp = return_bytes(@ini_get('post_max_size'));
$uploadlimit        = _AM_NEWBB_MEMLIMITTOLARGE;
if ($postmaxsize_iniphp < $memlimit_iniphp) {
    $uploadlimit = sprintf(_AM_NEWBB_MEMLIMITOK, return_bytes($postmaxsize_iniphp, true));
}

$adminObject->addInfoBox(_AM_NEWBB_PREFERENCES);
$templateNotice = $helper->getHandler('PermissionForum')->getTemplateNotice();
if (null !== $templateNotice) {
    $adminObject->addInfoBoxLine($templateNotice, 'information');
}

// START irmtfan better poll module display link and version - check if xoops poll module is available
if ($isOK) {
    $pollLink = _AM_NEWBB_AVAILABLE . ': ';
    $pollLink .= '<a href="' . XOOPS_URL . '/modules/' . $xoopspoll->getVar('dirname') . '/admin/index.php"';
    $pollLink .= ' alt="' . $xoopspoll->getVar('name') . ' ' . _VERSION . ' (' . $xoopspoll->getInfo('version') . ') "';
    $pollLink .= ' title="' . $xoopspoll->getVar('name') . ' ' . _VERSION . ' (' . $xoopspoll->getInfo('version') . ') "';
    $pollLink .= '>' . '(' . $xoopspoll->getVar('name') . ')</a>';
} else {
    $pollLink = _AM_NEWBB_NOTAVAILABLE;
}
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_POLLMODULE . ': %s', $pollLink));
// END irmtfan better poll module display link and version - check if xoops poll module is available
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_IMAGEMAGICK . ' %s', array_key_exists('imagemagick', $imageLibs) ? _AM_NEWBB_AUTODETECTED . $imageLibs['imagemagick'] : _AM_NEWBB_NOTAVAILABLE));
$adminObject->addInfoBoxLine(sprintf('NetPBM' . ': %s', array_key_exists('netpbm', $imageLibs) ? _AM_NEWBB_AUTODETECTED . $imageLibs['netpbm'] : _AM_NEWBB_NOTAVAILABLE));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_GDLIB . ' %s', array_key_exists('gd', $imageLibs) ? _AM_NEWBB_AUTODETECTED . $imageLibs['gd'] : _AM_NEWBB_NOTAVAILABLE));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_UPLOAD . ' %s', $uploadlimit));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_INDEX_PDF_PAGE, ''));

$adminObject->addInfoBox(_AM_NEWBB_BOARDSUMMARY);
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_TOTALTOPICS . ': %s', getTotalTopics()));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_TOTALPOSTS . ': %s', getTotalPosts()));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_TOTALVIEWS . ': %s', getTotalViews()));

$adminObject->addInfoBox(_AM_NEWBB_REPORT);
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_REPORT_PENDING . ': %s', $reportHandler->getCount(new \Criteria('report_result', 0))));
$adminObject->addInfoBoxLine(sprintf(_AM_NEWBB_REPORT_PROCESSED . ': %s', $reportHandler->getCount(new \Criteria('report_result', 1))));

$uploadFolders = $configurator->uploadFolders;
foreach ($uploadFolders as $value) {
    Utility::prepareFolder($value);
    $adminObject->addConfigBoxLine($value, 'folder');
}

$adminObject->displayNavigation(basename(__FILE__));

//------------- Test Data Buttons ----------------------------
if ($helper->getConfig('displaySampleButton')) {
    echo TestdataButtons::renderHtml($helper);
}
//------------- End Test Data Buttons ----------------------------

$adminObject->displayIndex();

require_once __DIR__ . '/admin_footer.php';

Utility::cleanCache();
//$cacheHelper = new \Xmf\Module\Helper\Cache('newbb');
//$cacheHelper->delete('config');
//$cacheHelper->delete('permission');

/**
 * @param             $sizeAsString
 * @param bool        $b
 * @return int|string
 */
function return_bytes($sizeAsString, $b = false)
{
    if (false !== $b) {
        $base   = log($sizeAsString) / log(1024);
        $suffix = ['', 'KB', 'MB', 'GB', 'TB'];

        return round(1024 ** ($base - floor($base))) . ' ' . $suffix[(int)floor($base)];
    }
    return match (mb_substr((string) $sizeAsString, -1)) {
        'M', 'm' => (int)$sizeAsString * 1048576,
        'K', 'k' => (int)$sizeAsString * 1024,
        'G', 'g' => (int)$sizeAsString * 1073741824,
        default => $sizeAsString,
    };
}
