<?php
require_once __DIR__ . '/inc/helpers.php';
require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM inquiries WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if (!$row) { flash('That inquiry no longer exists.', 'err'); redirect('index.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$row, $errors] = validate_inquiry($_POST, true);
    if (!$errors) {
        $stmt = db()->prepare('UPDATE inquiries SET client_name = :client_name, email = :email, phone = :phone, service = :service,
                               event_date = :event_date, location = :location, budget_usd = :budget_usd, message = :message, status = :status
                               WHERE id = :id');
        $stmt->execute(inquiry_params($row) + [':id' => $id]);
        flash('Changes saved.');
        redirect('read.php?id=' . $id);
    }
}
$title = 'Edit inquiry'; $action = 'update.php?id=' . $id; $submitLabel = 'Save changes'; $admin = true;
require __DIR__ . '/inc/header.php';
?>
<section class="page-head"><div><p class="kicker">Inquiry #<?= $id ?></p><h1>Edit inquiry</h1></div></section>
<?php require __DIR__ . '/inc/form.php'; require __DIR__ . '/inc/footer.php'; ?>
