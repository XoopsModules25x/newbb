<?php declare(strict_types=1);

/**
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       2000-2026 XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @since           2.5.9
 * @author          Michael Beck (aka Mamba)
 */

use Xmf\Request;
use Xoops\ModuleTools\Common\TestdataSample;
use Xoops\ModuleTools\Internal\SampleDataStore;
use Xoops\ModuleTools\Internal\SampleSetForm;
use XoopsModules\Newbb\ClubSample;
use XoopsModules\Newbb\Helper;

require dirname(__DIR__, 3) . '/include/cp_header.php';
require dirname(__DIR__) . '/preloads/autoloader.php';

$helper = Helper::getInstance();
$sample = new TestdataSample($helper);
$op = Request::getCmd('op', '');
if ('clear' === $op) {
    if ('POST' === $_SERVER['REQUEST_METHOD'] && Request::getInt('ok', 0, 'POST') === 1) {
        $sample->clearData();
    } else {
        xoops_cp_header();
        xoops_confirm(['ok' => 1, 'op' => 'clear'], 'index.php', _CO_NEWBB_CLEAR_SAMPLEDATA_CONFIRM, _CO_NEWBB_CONFIRM);
        xoops_cp_footer();
    }
    return;
}

if ('datasets' !== $op) {
    redirect_header($helper->url('admin/index.php'), 1, '');
    return;
}

// Only the shipped set has offsets. Restoring a local export preserves its timestamps.
if ('POST' === $_SERVER['REQUEST_METHOD'] && ($_POST['task'] ?? '') === 'import'
    && ($_POST['dataset'] ?? '') === 'english' && isset($_POST['confirm'])) {
    try {
        $module = $helper->getModule();
        $mid = (int) $module->getVar('mid');
        if (empty($GLOBALS['xoopsUserIsAdmin']) || !$GLOBALS['xoopsUser']->isAdmin($mid)) {
            throw new RuntimeException(_NOPERM);
        }
        $store = new SampleDataStore($GLOBALS['xoopsDB'], $mid, $module->getInfo('tables'));
        $store->withModuleLock(static function () use ($store, $module): void {
            $form = new SampleSetForm('newbb', $GLOBALS['xoopsSecurity']);
            $catalog = SampleDataStore::catalog(__DIR__);
            $form->confirm($catalog, 'english', 'import', (string) $module->getVar('version'), $_POST);
            ClubSample::load($store, __DIR__);
        });
        redirect_header($helper->url('admin/index.php'), 1, _CO_NEWBB_LOAD_SAMPLEDATA_SUCCESS);
        return;
    } catch (Throwable $error) {
        $html = '<p role="alert">' . htmlspecialchars($error->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    }
} else {
    $html = $sample->dataSets();
}
xoops_cp_header();
echo $html;
xoops_cp_footer();
