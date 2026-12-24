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

namespace XoopsModules\Newbb;

use DateTimeImmutable;
use RuntimeException;
use Xmf\Yaml;
use Xoops\Helpers\Utility\Filesystem;
use Xoops\ModuleTools\Internal\PathContainment;
use Xoops\ModuleTools\Internal\SampleDataStore;
use Xoops\ModuleTools\Internal\SampleFolders;
use Xoops\ModuleTools\Internal\Webmaster;
use Xoops\ModuleTools\Internal\SampleSets;

final class ClubSample
{
    public static function timestamp(string $offset, DateTimeImmutable $today): int
    {
        if (!preg_match('/^-([1-9]\d{0,3})d ([01]\d|2[0-3]):([0-5]\d)$/D', $offset, $parts)) {
            throw new RuntimeException('Invalid sample date.');
        }
        return $today->modify("-{$parts[1]} days")->setTime((int) $parts[2], (int) $parts[3])->getTimestamp();
    }

    /** Stage dated rows privately so the shipped set and its checksums never change. */
    public static function load(SampleDataStore $store, string $root, string $language): void
    {
        if (!in_array($language, ['english', 'arabic'], true)) {
            throw new RuntimeException('Unknown club sample.');
        }
        $destination = self::attachmentDirectory();
        $today = new DateTimeImmutable('today');
        $directory = XOOPS_VAR_PATH . '/data/newbb-' . bin2hex(random_bytes(12));
        if (!mkdir($directory, 0700)) {
            throw new RuntimeException('Cannot stage the forum sample.');
        }
        try {
            $columns = ['newbb_posts' => 'post_time', 'newbb_topics' => 'topic_time', 'newbb_stats' => 'time_update'];
            $files = SampleSets::fixtureFiles($root . '/' . $language);
            // Resolve dated rows before counting this week's and this month's activity.
            $periods = [2 => $today->modify('monday this week'), 3 => $today->modify('first day of this month')];
            $counts = [];
            foreach (array_keys($columns + $files) as $table) {
                $file = $files[$table];
                $target = $directory . '/' . basename($file);
                if (!isset($columns[$table])) {
                    if (!copy($file, $target)) {
                        throw new RuntimeException('Cannot copy a forum sample table.');
                    }
                    continue;
                }
                $rows = Yaml::readWrapped($file);
                $column = $columns[$table];
                foreach ($rows as $index => $row) {
                    if ($column === 'time_update') {
                        $rows[$index][$column] = $today->format('Y-m-d');
                        if ($row['stats_period'] !== 0) {
                            $rows[$index]['stats_value'] = $counts[$row['stats_id']][$row['stats_type']][$row['stats_period']] ?? 0;
                        }
                        continue;
                    }
                    $time = self::timestamp($row[$column], $today);
                    $rows[$index][$column] = $time;
                    $type = $column === 'post_time' ? 1 : 0;
                    foreach ($periods as $period => $start) {
                        if ($time >= $start->getTimestamp()) {
                            foreach ([0, $row['forum_id']] as $id) {
                                $counts[$id][$type][$period] = ($counts[$id][$type][$period] ?? 0) + 1;
                            }
                        }
                    }
                }
                $yaml = Yaml::dump($rows);
                if (!is_string($yaml) || file_put_contents($target, $yaml) !== strlen($yaml)) {
                    throw new RuntimeException('Cannot write the dated forum sample.');
                }
            }
            $store->loadLocked($directory, xoops_getHandler('groupperm'), static fn () => self::copyFiles($root, self::FILES, $destination));
        } finally {
            Filesystem::deleteDirectory($directory);
        }
    }

    private const FILES = [
        'newbb-sample-harbor-walk.zip',
        'newbb-sample-moonrise.jpg',
        'newbb-sample-red-rowboat.jpg',
        'newbb-sample-yellow-bicycle.jpg',
        'thumbs/newbb-sample-moonrise.jpg',
        'thumbs/newbb-sample-red-rowboat.jpg',
        'thumbs/newbb-sample-yellow-bicycle.jpg',
    ];

    /** @return list<string> */
    public static function referencedFiles(array $posts): array
    {
        $used = [];
        foreach ($posts as $post) {
            $raw = base64_decode((string) ($post['attachment'] ?? ''), true);
            foreach (self::FILES as $name) {
                if ($raw !== false && str_contains($raw, basename($name))) {
                    $used[$name] = true;
                }
            }
        }
        return array_keys($used);
    }

    public static function attachmentDirectory(): string
    {
        $preference = $GLOBALS['xoopsModuleConfig']['dir_attachments'] ?? 'uploads/newbb';
        $path = rtrim(str_replace('\\', '/', $GLOBALS['xoops']->path($preference)), '/');
        $root = rtrim(str_replace('\\', '/', XOOPS_UPLOAD_PATH), '/');
        if (!PathContainment::isInside($path, $root) || !PathContainment::isAllowedPath($path, $root)) {
            throw new RuntimeException('The forum attachment directory must be inside uploads.');
        }
        $parent = $path;
        while (strlen($parent) > strlen($root)) {
            if (PathContainment::isLink($parent)) {
                throw new RuntimeException('Linked forum attachment directories are not supported.');
            }
            $parent = dirname($parent);
        }
        $writable = file_exists($path) ? $path : dirname($path);
        $thumbs = $path . '/thumbs';
        if (!is_dir($writable) || !is_writable($writable) || PathContainment::isLink($thumbs)
            || (file_exists($thumbs) && (!is_dir($thumbs) || !is_writable($thumbs)))) {
            throw new RuntimeException('The forum attachment directory must be writable.');
        }
        return $path;
    }

    /** A table-only export keeps the original attachment names and timestamps. */
    public static function restore(SampleDataStore $store, string $root, string $directory): void
    {
        $files = self::referencedFiles(Yaml::readWrapped($directory . '/newbb_posts.yml'));
        $destination = self::attachmentDirectory();
        $pairs = SampleDataStore::catalog($root)->uploadPairs($directory);
        if ($pairs) {
            $pairs[0][1] = $destination;
        }
        $store->loadLocked($directory, xoops_getHandler('groupperm'), static function () use ($pairs, $root, $files, $destination): void {
            if (SampleFolders::copy($pairs, null, true)) {
                throw new RuntimeException('Cannot restore the exported forum attachments.');
            }
            self::copyFiles($root, $files, $destination);
        });
    }

    private static function copyFiles(string $root, array $files, string $destination): void
    {
        if (!$files) {
            return;
        }
        if (!Webmaster::isCurrentUser()) {
            throw new RuntimeException('A webmaster must import the sample attachments.');
        }
        $manifest = json_decode(file_get_contents($root . '/english/manifest.json'), true, flags: JSON_THROW_ON_ERROR);
        foreach ($files as $name) {
            $hash = $manifest['assets'][$name] ?? null;
            if (!$hash || PathContainment::isLink($destination . '/' . $name)
                || !is_file($root . '/uploads/' . $name) || hash_file('sha256', $root . '/uploads/' . $name) !== $hash
                || (file_exists($destination . '/' . $name) && hash_file('sha256', $destination . '/' . $name) !== $hash)) {
                throw new RuntimeException('A forum sample attachment is missing or conflicts with an existing upload.');
            }
        }
        $options = [
            'links' => 'fail',
            'dirMode' => 0755,
            'skip' => static fn (string $path, bool $dir): bool => $dir
                ? $path !== 'thumbs' : !in_array(str_replace('\\', '/', $path), $files, true),
        ];
        if (!Filesystem::copyDirectory($root . '/uploads', $destination, $options)) {
            throw new RuntimeException('Cannot copy the forum sample attachments.');
        }
    }

    /** @return list<string> Files that could not be removed. */
    public static function removeUnused(string $destination, array $used): array
    {
        $failed = [];
        foreach (array_diff(self::FILES, $used) as $name) {
            $path = $destination . '/' . $name;
            if (PathContainment::isLink($destination) || PathContainment::isLink(dirname($path))
                || PathContainment::isLink($path) || !is_file($path)) {
                continue;
            }
            // Preserve an owner's replacement even if it kept the sample name.
            $original = dirname(__DIR__) . '/testdata/uploads/' . $name;
            if (!is_file($original) || !is_string($hash = @hash_file('sha256', $original)) || @hash_file('sha256', $path) !== $hash) {
                continue;
            }
            if (!@unlink($path) && file_exists($path)) {
                $failed[] = $name;
            }
        }
        return $failed;
    }
}
