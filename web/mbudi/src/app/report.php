<?php
require __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$report = $id > 0 ? Report::by_id($id) : null;

header_top('Report detail');
?>
<?php if (!$report): ?>
<h2>Report not found</h2>
<p><a href="/reports.php">Back to the report list</a>.</p>
<?php else: ?>
<h2>#<?= h($report['id']) ?> — <?= h($report['title']) ?></h2>
<p>
  Status: <strong><?= h($report['status']) ?></strong><br>
  Owner: <strong><?= h($report['owner']) ?></strong><br>
  Logged: <?= h($report['created_at']) ?>
</p>
<p><?= nl2br(h($report['body'])) ?></p>
<p><a href="/reports.php">Back to the report list</a>.</p>
<?php endif; ?>
<?php
footer();
