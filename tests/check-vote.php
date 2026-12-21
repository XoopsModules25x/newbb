<?php declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}

// Run only against a disposable MariaDB instance. All vote rows are test fixtures.
define('NEWBB_FUNCTIONS_INI', true);
class XoopsDatabase
{
    public function __construct(public mysqli $conn)
    {
    }

    public function prefix(string $table): string
    {
        return $table;
    }
}
class XoopsPersistableObjectHandler
{
    public function __construct(protected XoopsDatabase $db)
    {
    }
}

$module = dirname(__DIR__);
require $module . '/class/RateHandler.php';

function checkVotes(mysqli $conn): void
{
    $handler = new \XoopsModules\Newbb\RateHandler(new XoopsDatabase($conn));
    $conn->query('CREATE TEMPORARY TABLE newbb_topics (topic_id INT PRIMARY KEY, votes INT, rating DOUBLE(6,4))');
    $conn->query('CREATE TEMPORARY TABLE newbb_votedata (ratingid INT PRIMARY KEY, topic_id INT, rating INT)');
    $conn->query('INSERT INTO newbb_topics VALUES (1,3,5),(2,1,8)');
    $conn->query('INSERT INTO newbb_votedata VALUES (1,1,4),(2,1,5),(3,1,6),(4,2,8)');
    if ($handler->deleteVote(4, 1)) {
        throw new RuntimeException('Mismatched topic.');
    }
    foreach ([1 => [2, 5.5], 2 => [1, 6.0], 3 => [0, 0.0]] as $id => [$votes, $rating]) {
        if (!$handler->deleteVote($id, 1)) {
            throw new RuntimeException('Could not remove vote.');
        }
        $row = $conn->query('SELECT votes, rating FROM newbb_topics WHERE topic_id = 1')->fetch_assoc();
        if ((int) $row['votes'] !== $votes || (float) $row['rating'] !== $rating) {
            throw new RuntimeException('Wrong total or average.');
        }
    }
    if ((int) $conn->query('SELECT COUNT(*) FROM newbb_votedata WHERE topic_id = 2')->fetch_row()[0] !== 1) {
        throw new RuntimeException('Other topic changed.');
    }
    $conn->query('INSERT INTO newbb_votedata VALUES (5,2,5)');
    if (!$handler->updateRating(2)) {
        throw new RuntimeException('Could not count new vote.');
    }
    $row = $conn->query('SELECT votes, rating FROM newbb_topics WHERE topic_id = 2')->fetch_assoc();
    if ((int) $row['votes'] !== 2 || (float) $row['rating'] !== 6.5) {
        throw new RuntimeException('Wrong average after insertion.');
    }
    echo "Vote totals and final vote passed.\n";
}
