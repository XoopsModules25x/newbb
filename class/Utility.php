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

    /** Keep custom prefixes but omit the old default. Unnamed posters already use the site label. */
    public static function guestPrefix(): string
    {
        $prefix = (string) ($GLOBALS['xoopsModuleConfig']['anonymous_prefix'] ?? '');

        return $prefix === $GLOBALS['xoopsConfig']['anonymous'] . '-' ? '' : $prefix;
    }

    /** Keep short legacy color names as well as the picker’s hex values. */
    public static function topicColor(mixed $color): ?string
    {
        if (!is_string($color) || strlen($color) > 10) {
            return null;
        }
        if ($color === '' || preg_match('/^#(?:[a-f0-9]{3,4}|[a-f0-9]{6}|[a-f0-9]{8})\z/i', $color)) {
            return $color;
        }
        static $keywords;
        $keywords ??= \HTMLPurifier_Config::createDefault()->get('Core.ColorKeywords');
        return isset($keywords[strtolower($color)]) ? $color : null;
    }

    /** Annotate rendered HTML without reserializing user content or changing explicit directions. */
    public static function quoteDirection(string $html): string
    {
        if (stripos($html, '<blockquote') === false) {
            return $html;
        }
        // Consume whole tags, including quoted attributes. Skip comments and raw text.
        $attributes = <<<'REGEX'
            (?:[^<>"']++|"[^"]*+"|'[^']*+')*+>
            REGEX;
        $markup = '~<!--.*?(?:--!?>|\z)|<(script|style|textarea|title)(?=[\s/>])' . $attributes
            . '.*?(?:</\1\s*>|\z)|<([a-z][^\s/<>]*+)' . $attributes . '~is';
        return preg_replace_callback($markup, static function (array $tag): string {
            if (!isset($tag[2]) || strcasecmp($tag[2], 'blockquote') !== 0) {
                return $tag[0];
            }
            $direction = <<<'REGEX'
                ~=\s*+(?:"[^"]*+"|'[^']*+'|[^\s>]*+)(*SKIP)(*F)|\sdir(?=[\s=/>])~i
                REGEX;
            if (preg_match($direction, $tag[0]) !== 0) {
                return $tag[0];
            }
            return substr_replace($tag[0], ' dir="auto"', 1 + strlen($tag[2]), 0);
        }, $html) ?? $html;
    }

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
