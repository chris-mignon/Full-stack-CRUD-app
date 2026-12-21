<?php
require_once __DIR__ . '/inc/helpers.php';
require_admin();
$row = ['status' => 'new']; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$row, $errors] = validate_inquiry($_POST, true);
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO inquiries (client_name, email, phone, service, event_date, location, budget_usd, message, status)
                               VALUES (:client_name, :email, :phone, :service, :event_date, :location, :budget_usd, :message, :status)');
        $stmt->execute(inquiry_params($row));
        flash('Inquiry added.');
        redirect('read.php?id=' . db()->lastInsertId());
    }
}
$title = 'Add inquiry'; $action = 'create.php'; $submitLabel = 'Add inquiry'; $admin = true;
require __DIR__ . '/inc/header.php';
?>
<section class="page-head"><div><p class="kicker">Inquiry desk</p><h1>Add an inquiry</h1></div></section>
<?php require __DIR__ . '/inc/form.php'; require __DIR__ . '/inc/footer.php'; ?>
