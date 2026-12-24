<?php declare(strict_types=1);

use XoopsModules\Newbb\TemporaryAttachments;
use XoopsModules\Newbb\Utility;

if (PHP_SAPI !== 'cli') {
    exit;
}
define('XOOPS_ROOT_PATH', $argv[1] ?? dirname(__DIR__, 3));
require XOOPS_ROOT_PATH . '/xoops_lib/vendor/autoload.php';
require dirname(__DIR__) . '/preloads/autoloader.php';

foreach (['', '#abc', '#1234', '#0000FF', '#12345678', 'Blue'] as $color) {
    if (Utility::topicColor($color) !== $color) {
        throw new RuntimeException('Expected a supported topic color.');
    }
}
foreach (['#12', '#12345', 'unknown', "red\n", 'red;', [], null] as $color) {
    if (Utility::topicColor($color) !== null) {
        throw new RuntimeException('Expected an invalid topic color.');
    }
}
if (!TemporaryAttachments::isSafeName('club_1.jpg') || TemporaryAttachments::isSafeName("club_1.jpg\n")) {
    throw new RuntimeException('Unexpected temporary attachment name.');
}
echo "Topic color and attachment checks passed.\n";
