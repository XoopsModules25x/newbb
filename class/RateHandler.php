<?php declare(strict_types=1);

namespace XoopsModules\Newbb;

/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */
//  ------------------------------------------------------------------------ //
//  Author: phppp (D.J., infomax@gmail.com)                                  //
//  URL: https://xoops.org                                                    //
//  Project: Article Project                                                 //
//  ------------------------------------------------------------------------ //

\defined('NEWBB_FUNCTIONS_INI') || require $GLOBALS['xoops']->path('modules/newbb/include/functions.ini.php');

/**
 * Class RateHandler
 */
class RateHandler extends \XoopsPersistableObjectHandler
{
    /**
     * @param \XoopsDatabase|null $db
     */
    public function __construct(?\XoopsDatabase $db = null)
    {
        parent::__construct($db, 'newbb_votedata', Rate::class, 'ratingid', '');
    }

    public function deleteVote(int $ratingId, int $topicId): bool
    {
        if ($ratingId < 1 || $topicId < 1) {
            return false;
        }
        $votes = $this->db->prefix('newbb_votedata');
        $conn = $this->db->conn;
        try {
            if (!$conn->execute_query("DELETE FROM $votes WHERE ratingid = ? AND topic_id = ?", [$ratingId, $topicId])
                || $conn->affected_rows !== 1) {
                return false;
            }

            return $this->updateRating($topicId);
        } catch (\mysqli_sql_exception $error) {
            error_log('NewBB vote removal failed: ' . $error->getMessage());
            return false;
        }
    }

    public function updateRating(int $topicId): bool
    {
        $votes = $this->db->prefix('newbb_votedata');
        $topics = $this->db->prefix('newbb_topics');
        try {
            return $this->db->conn->execute_query(
                "UPDATE $topics t JOIN (
                    SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS average_rating
                    FROM $votes WHERE topic_id = ?
                ) v SET t.votes = v.total, t.rating = v.average_rating WHERE t.topic_id = ?",
                [$topicId, $topicId]
            );
        } catch (\mysqli_sql_exception $error) {
            error_log('NewBB vote update failed: ' . $error->getMessage());
            return false;
        }
    }

    /**
     * @return void
     */
    public function synchronization(): void
    {
        //        return;
    }

    /**
     * clean orphan items from database
     *
     * @param string $table_link
     * @param string $field_link
     * @param string $field_object
     * @return bool   true on success
     */
    public function cleanOrphan($table_link = '', $field_link = '', $field_object = '') //cleanOrphan()
    {
        return parent::cleanOrphan($this->db->prefix('newbb_topics'), 'topic_id');
    }
}
