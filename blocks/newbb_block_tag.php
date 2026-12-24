<?php declare(strict_types=1);

/**
 * Tag blocks for NewBB 4.0+
 *
 * @copyright      2000-2026 XOOPS Project (https://xoops.org)
 * @license        GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author         Taiwen Jiang (phppp or D.J.) <php_pp@hotmail.com>
 * @since          4.00
 */

use XoopsModules\Newbb;

/**#@+
 * Function to display tag cloud
 * @param $options
 * @return array|null|bool
 */
function newbb_tag_block_cloud_show($options)
{
    if ((!class_exists('TagFormTag')) || (class_exists('TagFormTag') && !@require $GLOBALS['xoops']->path('modules/tag/blocks/block.php'))) {
        return null;
    }
    $block_content = tag_block_cloud_show($options, 'newbb');

    return $block_content;
}

/**
 * @param $options
 * @return null|string
 */
function newbb_tag_block_cloud_edit($options)
{
    if ((!class_exists('TagFormTag')) || (class_exists('TagFormTag') && !@require $GLOBALS['xoops']->path('modules/tag/blocks/block.php'))) {
        return null;
    }
    $form = tag_block_cloud_edit($options);

    return $form;
}

/**#@+
 * Function to display top tag list
 * @param array $options
 * @return array|false
 */
function newbb_tag_block_top_show(array $options)
{
    if ((!class_exists('TagFormTag')) || (class_exists('TagFormTag') && !@require $GLOBALS['xoops']->path('modules/tag/blocks/block.php'))) {
        return false;
    }
    $block_content = tag_block_top_show($options, 'newbb');

    return $block_content;
}

/**
 * @param array $options
 * @return string|null
 */
function newbb_tag_block_top_edit($options): ?string
{
    $tagBlock = $GLOBALS['xoops']->path('modules/tag/blocks/block.php');
    if (!is_readable($tagBlock)) {
        return null;
    }
    require_once $tagBlock;
    $form = tag_block_top_edit($options);

    return $form;
}
