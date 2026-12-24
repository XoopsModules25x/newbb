<?php declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}

use XoopsModules\Newbb\Utility;

define('XOOPS_ROOT_PATH', $argv[1] ?? dirname(__DIR__, 3));
define('_NOPERM', 'Denied');
require XOOPS_ROOT_PATH . '/xoops_lib/vendor/autoload.php';
require XOOPS_ROOT_PATH . '/class/xoopssecurity.php';
require dirname(__DIR__) . '/preloads/autoloader.php';

function redirect_header(string $url, int $delay, string $message): never
{
    throw new RuntimeException($message);
}

session_start();
$xoopsLogger = new class {
    public function addExtra(string $key, string $value): void
    {
    }
};
$xoopsSecurity = new XoopsSecurity();
$valid = $xoopsSecurity->createToken();
foreach ([['GET', $valid], ['POST', null], ['POST', 'wrong'], ['POST', $valid]] as [$method, $value]) {
    $_SERVER['REQUEST_METHOD'] = $method;
    $_POST = $value === null ? [] : ['XOOPS_TOKEN_REQUEST' => $value];
    $accepted = false;
    try {
        Utility::requireFormToken();
        $accepted = true;
    } catch (RuntimeException $error) {
        if ($error->getMessage() !== _NOPERM) {
            throw $error;
        }
    }
    if ($accepted !== ($method === 'POST' && $value === $valid)) {
        throw new RuntimeException('Unexpected form result.');
    }
}
echo "Form validation passed.\n";

$module = dirname(__DIR__);
$checks = [
    'admin/admin_synchronization.php' => "newbbSynchronization('forum')",
    'update_type.php' => '->exec(',
    'delete.php' => '$postHandler->delete',
    'topicmanager.php' => '$topicHandler->delete',
    'moderate.php' => '$moderateHandler->insert',
    'ratethread.php' => '$rateHandler->insert',
    'report.php' => '$reportHandler->insert',
];
foreach ($checks as $file => $write) {
    $source = file_get_contents("$module/$file");
    $guard = strpos($source, 'Utility::requireFormToken();');
    $operation = strpos($source, $write);
    if ($guard === false || $operation === false || $guard >= $operation) {
        throw new RuntimeException("Expected form verification before $write in $file");
    }
}
$sync = file_get_contents("$module/admin/admin_synchronization.php");
if (!str_contains($sync, "Request::getString('type', '', 'POST')") || !str_contains($sync, '->getTokenHTML()')
    || !str_contains($sync, 'xoops_confirm(') || str_contains($sync, 'admin_synchronization.php?type=')) {
    throw new RuntimeException('Synchronization and continuation must use verified forms.');
}
foreach (['templates', 'EXTRA/themes'] as $dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$module/$dir"));
    foreach ($files as $file) {
        if ($file->getExtension() !== 'tpl') {
            continue;
        }
        $source = file_get_contents($file->getPathname());
        if (preg_match('/<form\b[^\n]*action\.(?:post|topic)\.php[^\n]*>(?!\s*<\{securityToken\}>)/i', $source)) {
            throw new RuntimeException("Expected moderation token in $file");
        }
    }
}
echo "Post, topic, moderation, rating and report forms passed.\n";
