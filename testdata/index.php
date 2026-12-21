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
use Xoops\ModuleTools\Common\TestdataButtons;
use Xoops\ModuleTools\Common\TestdataSample;
use Xoops\ModuleTools\Internal\PackageLanguage;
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
        $module = $helper->getModule();
        $mid = (int) $module->getVar('mid');
        if (Request::getString('XOOPS_TOKEN_REQUEST', '', 'POST') === '' || !TestdataButtons::isAuthorizedRequest() || !$GLOBALS['xoopsUser']->isAdmin($mid)) {
            redirect_header($helper->url('admin/index.php'), 3, _NOPERM);
            return;
        }
        $db = $GLOBALS['xoopsDB'];
        $store = new SampleDataStore($db, $mid, $module->getInfo('tables'));
        try {
            $destination = ClubSample::attachmentDirectory();
            $result = $store->clear();
            $message = _CO_NEWBB_CLEAR_SAMPLEDATA_OK;
            if ($result['untransacted']) {
                $message .= ' ' . sprintf(PackageLanguage::label('', 'SAMPLEDATA_NO_TRANSACTION'), SampleDataStore::engineList($result['untransacted']));
            }
            if ($result['unverifiedForeignKeys']) {
                $message .= ' ' . sprintf(PackageLanguage::label('', 'SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED'), implode(', ', $result['unverifiedForeignKeys']));
            }
            $failed = $store->withModuleLock(static function () use ($db, $destination): array {
                $rows = $db->query('SELECT attachment FROM ' . $db->prefix('newbb_posts') . ' WHERE attachment IS NOT NULL');
                if (!$rows) {
                    throw new RuntimeException('Could not check the remaining forum attachments.');
                }
                $used = [];
                while ($row = $db->fetchArray($rows)) {
                    $used = array_merge($used, ClubSample::referencedFiles([$row]));
                }
                return ClubSample::removeUnused($destination, $used);
            });
            if ($failed) {
                $message .= ' Could not remove ' . implode(', ', $failed) . '.';
            }
        } catch (Throwable $error) {
            $message = $error->getMessage();
        }
        redirect_header($helper->url('admin/index.php'), 3, htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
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

// Both shipped sets have offsets. Restoring a local export preserves its timestamps.
if ('POST' === $_SERVER['REQUEST_METHOD'] && ($_POST['task'] ?? '') === 'import'
    && is_string($_POST['dataset'] ?? null) && isset($_POST['confirm'])
    && in_array(explode('/', $_POST['dataset'], 2)[0], ['english', 'arabic'], true)) {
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
            $id = $_POST['dataset'];
            $form->confirm($catalog, $id, 'import', (string) $module->getVar('version'), $_POST);
            if (!str_contains($id, '/')) {
                ClubSample::load($store, __DIR__, $id);
            } else {
                ClubSample::restore($store, __DIR__, $catalog->resolve($id)['path']);
            }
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
