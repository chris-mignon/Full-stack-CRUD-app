<?php
require_once __DIR__ . '/inc/helpers.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Use the Delete button on the inquiry list.'); }
csrf_check();
$stmt = db()->prepare('DELETE FROM inquiries WHERE id = :id');
$stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
flash($stmt->rowCount() ? 'Inquiry deleted.' : 'That inquiry was already deleted.', $stmt->rowCount() ? 'ok' : 'err');
redirect('index.php');
