<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/db.php';

const SERVICES = ['Videography / film', 'Event coverage', 'Photography', 'Content creation', 'Drone footage', 'Other / collaboration'];
const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'completed' => 'Completed', 'declined' => 'Declined'];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $to): never { header('Location: ' . $to); exit; }

/* One-time messages shown after a redirect. */
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

/* CSRF protection for every state-changing request. */
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Your session expired. Go back, refresh the page and try again.');
    }
}

/* Admin login */
function is_admin(): bool { return !empty($_SESSION['admin']); }
function require_admin(): void { if (!is_admin()) redirect('login.php'); }

/* Validate the inquiry form. Returns [cleanData, errors]. */
function validate_inquiry(array $in, bool $admin): array {
    $d = [
        'client_name' => trim((string)($in['client_name'] ?? '')),
        'email'       => trim((string)($in['email'] ?? '')),
        'phone'       => trim((string)($in['phone'] ?? '')),
        'service'     => (string)($in['service'] ?? ''),
        'event_date'  => trim((string)($in['event_date'] ?? '')),
        'location'    => trim((string)($in['location'] ?? '')),
        'budget_usd'  => trim((string)($in['budget_usd'] ?? '')),
        'message'     => trim((string)($in['message'] ?? '')),
        'status'      => $admin ? (string)($in['status'] ?? 'new') : 'new',
    ];
    $err = [];
    $len = fn(string $s) => function_exists('mb_strlen') ? mb_strlen($s) : strlen($s); // works even if mbstring is missing
    if ($len($d['client_name']) < 2 || $len($d['client_name']) > 100) $err['client_name'] = 'Enter a name between 2 and 100 characters.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || $len($d['email']) > 150) $err['email'] = 'Enter a valid email address.';
    if ($d['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{7,30}$/', $d['phone'])) $err['phone'] = 'Use digits, spaces, + ( ) or - only (7–30 characters).';
    if (!in_array($d['service'], SERVICES, true)) $err['service'] = 'Choose a service.';
    if ($d['event_date'] !== '') {
        $dt = DateTime::createFromFormat('Y-m-d', $d['event_date']);
        if (!$dt || $dt->format('Y-m-d') !== $d['event_date']) $err['event_date'] = 'Enter a valid date.';
    }
    if ($len($d['location']) > 120) $err['location'] = 'Location must be 120 characters or fewer.';
    if ($d['budget_usd'] !== '' && (!is_numeric($d['budget_usd']) || (float)$d['budget_usd'] < 0 || (float)$d['budget_usd'] > 99999999)) $err['budget_usd'] = 'Enter a budget of 0 or more.';
    if ($len($d['message']) < 10 || $len($d['message']) > 1000) $err['message'] = 'Describe the project in 10 to 1000 characters.';
    if (!array_key_exists($d['status'], STATUSES)) $err['status'] = 'Choose a status.';
    return [$d, $err];
}

/* Convert cleaned form data into DB parameters (empty optional fields become NULL). */
function inquiry_params(array $d): array {
    return [
        ':client_name' => $d['client_name'],
        ':email'       => $d['email'],
        ':phone'       => $d['phone'] !== '' ? $d['phone'] : null,
        ':service'     => $d['service'],
        ':event_date'  => $d['event_date'] !== '' ? $d['event_date'] : null,
        ':location'    => $d['location'] !== '' ? $d['location'] : null,
        ':budget_usd'  => $d['budget_usd'] !== '' ? $d['budget_usd'] : null,
        ':message'     => $d['message'],
        ':status'      => $d['status'],
    ];
}
