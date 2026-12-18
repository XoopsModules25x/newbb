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
