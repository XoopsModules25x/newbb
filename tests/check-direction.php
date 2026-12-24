<?php declare(strict_types=1);

use XoopsModules\Newbb\Utility;

if (PHP_SAPI !== 'cli') {
    exit;
}
define('XOOPS_ROOT_PATH', $argv[1] ?? dirname(__DIR__, 3));
require XOOPS_ROOT_PATH . '/xoops_lib/vendor/autoload.php';
require dirname(__DIR__) . '/preloads/autoloader.php';

foreach (['Anonymous', 'زائر'] as $label) {
    $GLOBALS['xoopsConfig']['anonymous'] = $label;
    foreach (['' => '', $label . '-' => '', 'Guest: ' => 'Guest: '] as $prefix => $expectedPrefix) {
        $GLOBALS['xoopsModuleConfig']['anonymous_prefix'] = $prefix;
        if (Utility::guestPrefix() !== $expectedPrefix) {
            throw new RuntimeException('Only the default anonymous prefix should be omitted.');
        }
    }
}

$untouched = <<<'HTML'
<!-- <blockquote> --><textarea><blockquote></textarea><script>let s = '<blockquote>';</script>
<span title="a > <blockquote>">Text</span><blockquote-other>Text</blockquote-other>
<blockquote DIR = 'rtl'>نادي</blockquote><blockquote dir=ltr>Club</blockquote>
HTML;
$attributes = ' data-dir="ltr" title="a > b dir=rtl" cite=' . str_repeat('a', 200000);
$body = $untouched . '<BLOCKQUOTE' . $attributes . '>نادي</BLOCKQUOTE>';
$expected = $untouched . '<BLOCKQUOTE dir="auto"' . $attributes . '>نادي</BLOCKQUOTE>';
if (Utility::quoteDirection($body) !== $expected || Utility::quoteDirection($expected) !== $expected) {
    throw new RuntimeException('Direction must preserve body content and remain stable on repeated rendering.');
}
echo "Newbb direction checks passed.\n";
