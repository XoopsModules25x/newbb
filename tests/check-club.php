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
require dirname(__DIR__) . '/preloads/autoloader.php';
require dirname(__DIR__) . '/class/ClubSample.php';
use XoopsModules\Newbb\ClubSample;
use Xmf\Yaml;

foreach (['english', 'arabic'] as $language) {
    $dir = dirname(__DIR__) . '/testdata/' . $language . '/';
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
            if ($language === 'arabic' && !preg_match('/^\p{Arabic}+$/u', $post['poster_name'])) {
                throw new RuntimeException('Expected an Arabic guest name.');
            }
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
        echo $language . ' ' . $day . ' newest post ' . gmdate('Y-m-d H:i', max($last)) . PHP_EOL;
    }

    if ($language === 'english') {
        $english = $manifest;
        $original = $posts;
    } else {
        if ($manifest['assets'] !== $english['assets'] || $manifest['rows'] !== $english['rows']) {
            throw new RuntimeException('The club sets must share the same uploads and row counts.');
        }
        foreach ($posts as $index => $post) {
            foreach (['post_id', 'topic_id', 'forum_id', 'post_time', 'attachment'] as $field) {
                if ($post[$field] !== $original[$index][$field]) {
                    throw new RuntimeException('Translated post changed ' . $field);
                }
            }
        }
    }
}

$uploads = sys_get_temp_dir() . '/newbb-club-' . bin2hex(random_bytes(8));
mkdir($uploads . '/thumbs', 0700, true);
try {
    $smarty = new Smarty();
    $smarty->left_delimiter = '<{';
    $smarty->right_delimiter = '}>';
    $smarty->setCompileDir($uploads . '/compile');
    $smarty->assign('xoops_url', 'https://example.org');
    $smarty->assign('block', ['indexNav' => false, 'topics' => [[
        'forum_id' => 1, 'post_id' => 1, 'title' => 'Walk', 'forum_name' => 'Club',
        'topic_poster' => 'Guest', 'time' => '12:00',
        'post_text' => \XoopsModules\Newbb\Utility::quoteDirection('<blockquote class="quote">نادي</blockquote><blockquote dir="ltr">Club</blockquote>'),
    ]]]);
    $html = $smarty->fetch(dirname(__DIR__) . '/templates/blocks/newbb_block_text.tpl');
    if (!str_contains($html, '<blockquote dir="auto" class="quote">نادي</blockquote><blockquote dir="ltr">Club</blockquote>')) {
        throw new RuntimeException('Quoted posts must preserve attributes and explicit direction.');
    }

    foreach ($manifest['assets'] as $file => $hash) {
        copy(dirname(__DIR__) . '/testdata/uploads/' . $file, $uploads . '/' . $file);
    }
    define('XOOPS_UPLOAD_PATH', $uploads);
    $xoops = new class {
        public function path(string $value): string
        {
            return str_replace('uploads/', XOOPS_UPLOAD_PATH . '/', $value);
        }
    };
    $xoopsModuleConfig['dir_attachments'] = 'uploads/club';
    if (ClubSample::attachmentDirectory() !== str_replace('\\', '/', $uploads) . '/club') {
        throw new RuntimeException('The configured attachment folder was ignored.');
    }
    foreach (['outside', 'uploads/../elsewhere', 'uploads/newbb-sample-harbor-walk.zip'] as $invalid) {
        $xoopsModuleConfig['dir_attachments'] = $invalid;
        try {
            ClubSample::attachmentDirectory();
        } catch (RuntimeException) {
            continue;
        }
        throw new RuntimeException('Invalid attachment directory accepted.');
    }
    $used = ClubSample::referencedFiles($posts);
    if (count($used) !== 7 || ClubSample::removeUnused($uploads, $used)) {
        throw new RuntimeException('Referenced files must stay.');
    }
    foreach ($used as $file) {
        if (!is_file($uploads . '/' . $file)) {
            throw new RuntimeException('Lost a referenced file.');
        }
    }
    file_put_contents($uploads . '/newbb-sample-owner.jpg', 'keep');
    if (ClubSample::removeUnused($uploads, []) || ClubSample::removeUnused($uploads, [])
        || !is_file($uploads . '/newbb-sample-owner.jpg')) {
        throw new RuntimeException('Cleanup must be repeatable and keep unrelated uploads.');
    }
    foreach ($used as $file) {
        if (file_exists($uploads . '/' . $file)) {
            throw new RuntimeException('Unused sample upload remained.');
        }
    }
    echo "Seven files protected while referenced and removed on clear.\n";
} finally {
    \Xoops\Helpers\Utility\Filesystem::deleteDirectory($uploads);
}
