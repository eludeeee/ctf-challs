<?php
require __DIR__ . '/includes/bootstrap.php';

$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$rows = $status === '' ? Report::all_reports() : Report::by_status($status);

header_top('Reports');
?>
<h2>All reports</h2>
<p>
  Filter by status:
  <a href="/reports.php">all</a> ·
  <a href="/reports.php?status=open">open</a> ·
  <a href="/reports.php?status=progress">progress</a> ·
  <a href="/reports.php?status=done">done</a>
</p>
<table>
  <tr><th>ID</th><th>Title</th><th>Status</th><th>Owner</th><th>Logged</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= h($r['id']) ?></td>
    <td><a href="/report.php?id=<?= h($r['id']) ?>"><?= h($r['title']) ?></a></td>
    <td><?= h($r['status']) ?></td>
    <td><?= h($r['owner']) ?></td>
    <td><?= h($r['created_at']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php
footer();
