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

if (PHP_SAPI !== 'cli') {
    exit;
}
require $argv[1];
require dirname(__DIR__) . '/class/ClubSample.php';
use XoopsModules\Newbb\ClubSample;
use Xmf\Yaml;

$dir = dirname(__DIR__) . '/testdata/english/';
$manifest = json_decode(file_get_contents($dir . 'manifest.json'), true, flags: JSON_THROW_ON_ERROR);
foreach ($manifest['checksums'] as $file => $hash) {
    if (hash_file('sha256', $dir . $file) !== $hash) {
        throw new RuntimeException('Changed fixture ' . $file);
    }
}
$posts = Yaml::readWrapped($dir . 'newbb_posts.yml');
$topics = Yaml::readWrapped($dir . 'newbb_topics.yml');
if (count($posts) !== 129 || count($topics) !== 27 || count(array_unique(array_column($posts, 'poster_name'))) !== 15) {
    throw new RuntimeException('Unexpected club size.');
}
foreach (['2026-12-18', '2026-12-25'] as $day) {
    $today = new DateTimeImmutable($day, new DateTimeZone('UTC'));
    $last = [];
    foreach ($posts as $post) {
        $id = $post['topic_id'];
        $time = ClubSample::timestamp($post['post_time'], $today);
        if ($post['uid'] !== 0 || $time <= ($last[$id] ?? 0) || $time >= $today->getTimestamp()) {
            throw new RuntimeException('Invalid guest or reply time.');
        }
        if (!isset($last[$id]) && $time !== ClubSample::timestamp($topics[$id - 1]['topic_time'], $today)) {
            throw new RuntimeException('Topic and first post disagree.');
        }
        $last[$id] = $time;
    }
    if (gmdate('Y-m-d', max($last)) !== $today->modify('-1 day')->format('Y-m-d')) {
        throw new RuntimeException('Newest post must be from yesterday.');
    }
    echo $day . ' newest post ' . gmdate('Y-m-d H:i', max($last)) . PHP_EOL;
}
