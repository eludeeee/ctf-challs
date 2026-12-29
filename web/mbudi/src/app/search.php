<?php
require __DIR__ . '/includes/bootstrap.php';

$q = isset($_GET['q']) ? (string)$_GET['q'] : '';
$term = trim($q);

$rows = array();
if ($term !== '') {
    $rows = Report::search($q);
}

header_top('Search reports');
?>
<h2>Report title search</h2>
<form method="get" action="/search.php">
  <input type="text" name="q" size="40" value="<?= h($q) ?>" placeholder="title keyword">
  <button type="submit">Search</button>
</form>
<p class="hint">Keyword lookup on report titles; the input is tidied before lookup.</p>

<?php if ($term !== ''): ?>
<p><?= count($rows) ?> matching report(s).</p>
<?php if ($rows): ?>
<table>
  <tr><th>ID</th><th>Title</th><th>Status</th><th>Owner</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= h($r['id']) ?></td>
    <td><a href="/report.php?id=<?= h($r['id']) ?>"><?= h($r['title']) ?></a></td>
    <td><?= h($r['status']) ?></td>
    <td><?= h($r['owner']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php endif; ?>
<?php
footer();
