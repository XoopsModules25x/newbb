<?php declare(strict_types=1);
/**
 * NewBB,  the forum module for XOOPS project
 *
 * @copyright      2000-2026 XOOPS Project (https://xoops.org)
 * @license        GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author         Taiwen Jiang (phppp or D.J.) <phppp@users.sourceforge.net>
 * @since          4.00
 */
defined('NEWBB_FUNCTIONS_INI') || require __DIR__ . '/functions.ini.php';
define('NEWBB_FUNCTIONS_TOPIC_LOADED', true);

if (!defined('NEWBB_FUNCTIONS_TOPIC')) {
    define('NEWBB_FUNCTIONS_TOPIC', 1);

    /**
     * Create full title of a topic
     *
     * the title is composed of [type_name] if type_id is greater than 0 plus topic Title
     * @param         $topicTitle
     * @param null    $prefixName
     * @param null    $prefixColor
     * @return string
     */
    function newbbGetTopicTitle($topicTitle, $prefixName = null, $prefixColor = null)
    {
        return getTopicTitle($topicTitle, $prefixName = null, $prefixColor = null);
    }

    /**
     * @param         $topicTitle
     * @param null    $prefixName
     * @param null    $prefixColor
     * @return string
     */
    function getTopicTitle($topicTitle, $prefixName = null, $prefixColor = null)
    {
        if (empty($prefixName)) {
            return $topicTitle;
        }
        $prefixColor = \XoopsModules\Newbb\Utility::topicColor($prefixColor);
        $topicPrefix = $prefixColor ? '<em style="font-style: normal; color: ' . $prefixColor . ';">[' . $prefixName . ']</em> ' : '[' . $prefixName . '] ';

        return $topicPrefix . $topicTitle;
    }
}
