<?php
require __DIR__ . '/includes/bootstrap.php';

$people = Staff::all();

header_top('Staff');
?>
<h2>Terminal staff</h2>
<table>
  <tr><th>Name</th><th>Role</th><th>Contact</th></tr>
  <?php foreach ($people as $p): ?>
  <tr>
    <td><?= h($p['name']) ?></td>
    <td><?= h($p['role']) ?></td>
    <td><?= h($p['email']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php
footer();
