<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

// Safe input retrieval using filter_input (Section 19.6)
$q = trim((string) ($_GET['q'] ?? ''));
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, [
    'options' => ['default' => 1, 'min_range' => 1]
]) ?? 1;

$limit = 3; // Notices per page
$offset = ($page - 1) * $limit;

$notices = [];
$totalNotices = 0;

try {
    if ($q !== '') {
        $searchParam = '%' . $q . '%';
        $countRow = db_one(
            'SELECT COUNT(*) AS c FROM notices WHERE title LIKE ? OR body LIKE ?',
            [$searchParam, $searchParam]
        );
        $totalNotices = (int) ($countRow['c'] ?? 0);

        $notices = db_select(
            "SELECT id, title, body, posted_by, created_at 
             FROM notices 
             WHERE title LIKE ? OR body LIKE ? 
             ORDER BY created_at DESC 
             LIMIT {$limit} OFFSET {$offset}",
            [$searchParam, $searchParam]
        );
    } else {
        $countRow = db_one('SELECT COUNT(*) AS c FROM notices');
        $totalNotices = (int) ($countRow['c'] ?? 0);

        $notices = db_select(
            "SELECT id, title, body, posted_by, created_at 
             FROM notices 
             ORDER BY created_at DESC 
             LIMIT {$limit} OFFSET {$offset}"
        );
    }
} catch (DatabaseException $ex) {
    app_log('Notice board DB query note: ' . $ex->getMessage());

    // In-memory fallback (Exercise 11.5 & 13.3)
    $staticNotices = [
        ['id' => 1, 'title' => 'Mid-term Examination Timetable', 'body' => 'Exams commence on Monday next week. Please carry your student ID card.', 'posted_by' => 'Dean Academics', 'created_at' => '2026-11-01 10:00:00'],
        ['id' => 2, 'title' => 'Campus Placement Drive - TechCorp', 'body' => 'Registrations are open for 5th semester students with CGPA >= 6.0 and no active backlogs.', 'posted_by' => 'Training & Placement Cell', 'created_at' => '2026-11-03 14:30:00'],
        ['id' => 3, 'title' => 'Document Verification Notice', 'body' => 'All enrolled students must upload verified copies of marksheets and ID proofs to Campus Hub.', 'posted_by' => 'Registrar Office', 'created_at' => '2026-11-05 09:15:00'],
        ['id' => 4, 'title' => 'Annual Cultural Fest Auditions', 'body' => 'Auditions for drama, music, and dance clubs will begin this Friday in the Main Auditorium.', 'posted_by' => 'Student Council', 'created_at' => '2026-11-08 16:00:00'],
    ];

    if ($q !== '') {
        $staticNotices = array_filter($staticNotices, function ($n) use ($q) {
            return stripos($n['title'], $q) !== false || stripos($n['body'], $q) !== false;
        });
    }

    usort($staticNotices, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
    $totalNotices = count($staticNotices);
    $notices = array_slice($staticNotices, $offset, $limit);
}

$totalPages = max(1, (int) ceil($totalNotices / $limit));

$pageTitle = 'Campus Notice Board';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header-flex">
        <div>
            <h2>Campus Notice Board</h2>
            <p class="subtitle">Official university notices, examination schedules, and placement updates.</p>
        </div>
        <div>
            <!-- Notice Search Form with GET method (Section 13) -->
            <form method="get" action="notices.php" class="search-form">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search notices..." class="search-input">
                <button type="submit" class="btn btn-sm btn-primary">Search</button>
                <?php if ($q !== ''): ?>
                    <a href="notices.php" class="btn btn-sm btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if ($q !== ''): ?>
        <p class="search-feedback">
            Showing results for <strong>"<?= e($q) ?>"</strong> (<?= $totalNotices ?> notice<?= $totalNotices === 1 ? '' : 's' ?> found):
        </p>
    <?php endif; ?>

    <?php if ($notices === []): ?>
        <div class="alert alert-info">No campus announcements match your criteria.</div>
    <?php else: ?>
        <div class="notices-list">
            <?php foreach ($notices as $n): ?>
                <div class="notice-card">
                    <div class="notice-meta">
                        <span class="notice-author">📌 <?= e($n['posted_by']) ?></span>
                        <span class="notice-date"><?= format_date($n['created_at']) ?></span>
                    </div>
                    <h3 class="notice-title"><?= e($n['title']) ?></h3>
                    <p class="notice-body"><?= nl2br(e($n['body'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination Links using For Loop (Section 9 & 21) -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="notices.php?page=<?= $p ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>" class="page-link <?= $p === $page ? 'active' : '' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
