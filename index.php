<?php
require_once __DIR__ . '/inc/helpers.php';
require_admin();

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 10;

$where = []; $params = [];
if ($q !== '') {
    $where[] = '(client_name LIKE :q1 OR email LIKE :q2 OR location LIKE :q3)';
    $params[':q1'] = $params[':q2'] = $params[':q3'] = "%$q%";
}
if (array_key_exists($status, STATUSES)) { $where[] = 'status = :status'; $params[':status'] = $status; }
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = db()->prepare("SELECT COUNT(*) FROM inquiries $sqlWhere");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page = min($page, $pages);
$offset = ($page - 1) * $per;

$stmt = db()->prepare("SELECT id, client_name, email, service, event_date, status, created_at FROM inquiries $sqlWhere ORDER BY created_at DESC, id DESC LIMIT $per OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$counts = array_fill_keys(array_keys(STATUSES), 0);
foreach (db()->query('SELECT status, COUNT(*) c FROM inquiries GROUP BY status') as $r) $counts[$r['status']] = (int)$r['c'];

$title = 'Inquiries';
require __DIR__ . '/inc/header.php';
$qs = fn(array $o) => http_build_query(array_filter(array_merge(['q' => $q, 'status' => $status], $o), fn($v) => $v !== '' && $v !== null));
?>
<section class="page-head">
  <div><p class="kicker">Inquiry desk</p><h1>Project inquiries</h1></div>
  <a class="btn" href="create.php">Add inquiry</a>
</section>

<ul class="stats" aria-label="Inquiries by status">
  <?php foreach (STATUSES as $k => $label): ?>
    <li><a href="?status=<?= e($k) ?>" class="<?= $status === $k ? 'is-active' : '' ?>"><strong><?= $counts[$k] ?></strong><span><?= e($label) ?></span></a></li>
  <?php endforeach; ?>
</ul>

<form method="get" class="searchbar" role="search">
  <label class="sr" for="q">Search inquiries</label>
  <input id="q" name="q" type="search" placeholder="Search name, email or location" value="<?= e($q) ?>">
  <label class="sr" for="status-filter">Filter by status</label>
  <select id="status-filter" name="status"><option value="">All statuses</option><?php foreach (STATUSES as $k => $label): ?><option value="<?= e($k) ?>"<?= $status === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
  <button class="btn btn-ghost" type="submit">Filter</button>
  <?php if ($q !== '' || $status !== ''): ?><a class="linkbtn" href="index.php">Clear</a><?php endif; ?>
</form>

<?php if (!$rows): ?>
  <div class="card empty"><h2>No inquiries found</h2><p><?= ($q !== '' || $status !== '') ? 'Try a different search or clear the filters.' : 'New inquiries from the public form will appear here. You can also add one yourself.' ?></p></div>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>Client</th><th>Service</th><th>Event date</th><th>Status</th><th>Received</th><th><span class="sr">Actions</span></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><a class="strong" href="read.php?id=<?= (int)$r['id'] ?>"><?= e($r['client_name']) ?></a><br><small><?= e($r['email']) ?></small></td>
      <td><?= e($r['service']) ?></td>
      <td><?= $r['event_date'] ? e(date('j M Y', strtotime($r['event_date']))) : '—' ?></td>
      <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(STATUSES[$r['status']]) ?></span></td>
      <td><?= e(date('j M Y', strtotime($r['created_at']))) ?></td>
      <td class="row-actions">
        <a href="read.php?id=<?= (int)$r['id'] ?>">View</a>
        <a href="update.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" action="delete.php" class="inline" data-confirm="Delete the inquiry from <?= e($r['client_name']) ?>? This cannot be undone.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="linkbtn danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<nav class="pager" aria-label="Pagination">
  <span><?= $total ?> inquir<?= $total === 1 ? 'y' : 'ies' ?></span>
  <?php if ($page > 1): ?><a href="?<?= e($qs(['page' => $page - 1])) ?>">Previous</a><?php endif; ?>
  <span>Page <?= $page ?> of <?= $pages ?></span>
  <?php if ($page < $pages): ?><a href="?<?= e($qs(['page' => $page + 1])) ?>">Next</a><?php endif; ?>
</nav>
<?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
