<?php declare(strict_types=1);

namespace XoopsModules\Newbb;

use Xmf\Module\Helper\Cache;

/** @var Helper $helper */

/**
 * Class Utility
 */
class Utility extends Common\SysUtility
{
    //--------------- Custom module methods -----------------------------

    public static function requireFormToken(): void
    {
        $token = $_POST['XOOPS_TOKEN_REQUEST'] ?? null;
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_string($token) || $token === ''
            || !$GLOBALS['xoopsSecurity']->check(true, $token)) {
            \redirect_header('index.php', 3, \_NOPERM);
            exit;
        }
    }


    public static function cleanCache(): void
    {
        $cacheHelper = new Cache('newbb');
        if (\method_exists($cacheHelper, 'clear')) {
            $cacheHelper->clear();

            return;
        }
        // for 2.5 systems, clear everything
        require_once XOOPS_ROOT_PATH . '/modules/system/class/maintenance.php';
        $maintenance = new \SystemMaintenance();
        $cacheList   = [
            3, // xoops_cache
        ];
        $maintenance->CleanCache($cacheList);
        \xoops_setActiveModules();
    }

    /**
     * Checks if a user is admin of NewBB
     *
     * @return bool
     */
    public static function userIsAdmin()
    {
        $helper = Helper::getInstance();

        static $newbbIsAdmin;

        if (isset($newbbIsAdmin)) {
            return $newbbIsAdmin;
        }

        if ($GLOBALS['xoopsUser']) {
            $newbbIsAdmin = $GLOBALS['xoopsUser']->isAdmin($helper->getModule()->getVar('mid'));
        } else {
            $newbbIsAdmin = false;
        }

        return $newbbIsAdmin;
    }

    /**
     * Whether the configured poll module can be used: installed, active and XoopsPoll
     * 2.0.1 or later. Module versions are compared as XOOPS version strings such as
     * "2.1.0".
     */
    public static function isPollModuleSupported($module): bool
    {
        return $module instanceof \XoopsModule
               && (bool)$module->getVar('isactive')
               && \version_compare((string)$module->getVar('version'), '2.0.1', '>=');
    }
}
