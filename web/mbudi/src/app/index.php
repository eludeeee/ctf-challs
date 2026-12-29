<?php
require __DIR__ . '/includes/bootstrap.php';

$recent = Report::recent(5);

header_top('Home');
?>
<h2>Terminal reports</h2>
<p>Welcome to the Northwind Freight Terminal staff portal. Maintenance and
operations reports are logged here each shift.</p>

<h3>Latest reports</h3>
<table>
  <tr><th>ID</th><th>Title</th><th>Status</th><th>Owner</th></tr>
  <?php foreach ($recent as $r): ?>
  <tr>
    <td><?= h($r['id']) ?></td>
    <td><a href="/report.php?id=<?= h($r['id']) ?>"><?= h($r['title']) ?></a></td>
    <td><?= h($r['status']) ?></td>
    <td><?= h($r['owner']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>

<p><a href="/reports.php">All reports</a> · <a href="/staff.php">Staff on duty</a></p>
<?php
footer();
