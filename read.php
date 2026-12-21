<?php
require_once __DIR__ . '/inc/helpers.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM inquiries WHERE id = :id');
$stmt->execute([':id' => $id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); flash('That inquiry no longer exists.', 'err'); redirect('index.php'); }

$title = $r['client_name'];
require __DIR__ . '/inc/header.php';
$val = fn($v, $fmt = null) => ($v === null || $v === '') ? '—' : e($fmt ? $fmt($v) : $v);
?>
<section class="page-head">
  <div><p class="kicker">Inquiry #<?= (int)$r['id'] ?></p><h1><?= e($r['client_name']) ?></h1></div>
  <div class="actions"><a class="btn" href="update.php?id=<?= (int)$r['id'] ?>">Edit</a><a class="btn btn-ghost" href="index.php">Back to list</a></div>
</section>
<article class="card detail">
  <dl>
    <dt>Status</dt><dd><span class="badge badge-<?= e($r['status']) ?>"><?= e(STATUSES[$r['status']]) ?></span></dd>
    <dt>Email</dt><dd><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
    <dt>Phone</dt><dd><?= $r['phone'] ? '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $r['phone'])) . '">' . e($r['phone']) . '</a>' : '—' ?></dd>
    <dt>Service</dt><dd><?= e($r['service']) ?></dd>
    <dt>Event date</dt><dd><?= $val($r['event_date'], fn($d) => date('l, j F Y', strtotime($d))) ?></dd>
    <dt>Location</dt><dd><?= $val($r['location']) ?></dd>
    <dt>Budget</dt><dd><?= $val($r['budget_usd'], fn($b) => '$' . number_format((float)$b, 2)) ?></dd>
    <dt>Received</dt><dd><?= e(date('j M Y, g:i a', strtotime($r['created_at']))) ?></dd>
    <dt>Last updated</dt><dd><?= e(date('j M Y, g:i a', strtotime($r['updated_at']))) ?></dd>
  </dl>
  <h2>Project details</h2>
  <p class="message"><?= nl2br(e($r['message'])) ?></p>
</article>
<?php require __DIR__ . '/inc/footer.php'; ?>
