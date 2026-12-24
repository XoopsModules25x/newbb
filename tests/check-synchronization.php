<?php declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}

define('NEWBB_FUNCTIONS_INI', true);

final class SynchronizationFixture
{
    public static array $calls = [];

    public static function getInstance(): self
    {
        return new self();
    }

    public function getHandler(string $name): self
    {
        self::$calls[] = $name;
        return $this;
    }

    public function synchronization(): void
    {
    }

    public function reset(): void
    {
    }
}

class_alias(SynchronizationFixture::class, 'XoopsModules\Newbb\Helper');
require dirname(__DIR__) . '/include/functions.recon.php';
foreach (['topic', 'stats', ['readtopic', 'readforum']] as $selection) {
    SynchronizationFixture::$calls = [];
    newbbSynchronization($selection);
    if (SynchronizationFixture::$calls !== (array) $selection) {
        throw new RuntimeException('Unexpected synchronization handlers.');
    }
}
echo "Synchronization selection passed.\n";
