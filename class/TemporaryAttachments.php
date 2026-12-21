<?php declare(strict_types=1);

namespace XoopsModules\Newbb;

/**
 * NewBB, XOOPS forum module
 *
 * @copyright      2000-2026 XOOPS Project (https://xoops.org)
 * @license        GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

/**
 * Attachments uploaded while a post is still being written.
 *
 * The list lives in the session, keyed by a random form id. The form carries only
 * that id, so a client can neither name nor add files: every entry was put there by
 * the upload code, and every file name is checked again before it is used.
 */
final class TemporaryAttachments
{
    private const SESSION_KEY = 'newbb_attachments_tmp';
    private const MAX_FORMS   = 20;

    /**
     * The form id sent back by the browser, or '' when it is not one we issued.
     */
    public static function formId(string $submitted): string
    {
        return 1 === \preg_match('/^[a-f0-9]{32}$/', $submitted) ? $submitted : '';
    }

    public static function newFormId(): string
    {
        return \bin2hex(\random_bytes(16));
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function load(string $formId): array
    {
        if ('' === $formId || !isset($_SESSION[self::SESSION_KEY][$formId]) || !\is_array($_SESSION[self::SESSION_KEY][$formId])) {
            return [];
        }

        $list = [];
        foreach ($_SESSION[self::SESSION_KEY][$formId] as $key => $entry) {
            if (\is_array($entry) && isset($entry[0], $entry[1], $entry[2])
                && \is_string($entry[0]) && self::isSafeName($entry[0])) {
                $list[(string)$key] = [$entry[0], (string)$entry[1], (string)$entry[2]];
            }
        }

        return $list;
    }

    /**
     * @param array<string, array{0: string, 1: string, 2: string}> $list
     */
    public static function save(string $formId, array $list): void
    {
        if ('' === $formId) {
            return;
        }
        if (!isset($_SESSION[self::SESSION_KEY]) || !\is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
        unset($_SESSION[self::SESSION_KEY][$formId]);
        if ([] !== $list) {
            $_SESSION[self::SESSION_KEY][$formId] = $list;
        }
        // Keep only the most recent forms of this session.
        while (\count($_SESSION[self::SESSION_KEY]) > self::MAX_FORMS) {
            \array_shift($_SESSION[self::SESSION_KEY]);
        }
    }

    public static function clear(string $formId): void
    {
        self::save($formId, []);
    }

    /**
     * Full path of a temporary file, or null when the name is not a plain file name
     * inside the upload cache folder.
     */
    public static function cachePath(string $name): ?string
    {
        if (!self::isSafeName($name)) {
            return null;
        }
        $path = XOOPS_CACHE_PATH . '/' . $name;

        return \is_file($path) ? $path : null;
    }

    /**
     * Names produced by the uploader: letters, digits, dot, underscore and hyphen,
     * no leading dot and no path.
     */
    public static function isSafeName(string $name): bool
    {
        return 1 === \preg_match('/^[A-Za-z0-9_-][A-Za-z0-9._-]*\z/', $name)
               && !\str_contains($name, '..')
               && \basename($name) === $name;
    }
}
