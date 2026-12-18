<?php
require_once __DIR__ . '/inc/helpers.php';
$row = []; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (trim((string)($_POST['website'] ?? '')) !== '') { redirect('inquire.php'); } // honeypot: bots fill this in
    [$row, $errors] = validate_inquiry($_POST, false);
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO inquiries (client_name, email, phone, service, event_date, location, budget_usd, message, status)
                               VALUES (:client_name, :email, :phone, :service, :event_date, :location, :budget_usd, :message, :status)');
        $stmt->execute(inquiry_params($row));
        flash('Thanks, ' . $row['client_name'] . '. Your inquiry was received and I will reply by email.');
        redirect('inquire.php');
    }
}
$title = 'Send an inquiry'; $action = 'inquire.php'; $submitLabel = 'Send inquiry'; $admin = false;
require __DIR__ . '/inc/header.php';
?>
<section class="page-head"><div><p class="kicker">Project inquiries</p><h1>Have a good one in mind?</h1><p class="lead">Share a few details about your project and I will reply by email.</p></div></section>
<?php require __DIR__ . '/inc/form.php'; require __DIR__ . '/inc/footer.php'; ?>
