<?php
/* Shared create/edit/public form. Expects: $row (array), $errors (array), $action (string), $submitLabel (string), $admin (bool) */
$field = fn(string $k) => e($row[$k] ?? '');
$err = fn(string $k) => isset($errors[$k]) ? '<p class="field-error" id="err-' . $k . '">' . e($errors[$k]) . '</p>' : '';
$aria = fn(string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="err-' . $k . '"' : '';
?>
<form method="post" action="<?= e($action) ?>" class="card form" novalidate>
  <?= csrf_field() ?>
  <div class="hp" aria-hidden="true"><label>Leave blank <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="grid-2">
    <div class="row"><label for="client_name">Name *</label><input id="client_name" name="client_name" maxlength="100" required value="<?= $field('client_name') ?>"<?= $aria('client_name') ?>><?= $err('client_name') ?></div>
    <div class="row"><label for="email">Email *</label><input id="email" name="email" type="email" maxlength="150" required value="<?= $field('email') ?>"<?= $aria('email') ?>><?= $err('email') ?></div>
    <div class="row"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" maxlength="30" value="<?= $field('phone') ?>"<?= $aria('phone') ?>><?= $err('phone') ?></div>
    <div class="row"><label for="service">Service *</label>
      <select id="service" name="service" required<?= $aria('service') ?>><option value="">Select a service</option>
      <?php foreach (SERVICES as $s): ?><option<?= ($row['service'] ?? '') === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><?= $err('service') ?></div>
    <div class="row"><label for="event_date">Event date</label><input id="event_date" name="event_date" type="date" value="<?= $field('event_date') ?>"<?= $aria('event_date') ?>><?= $err('event_date') ?></div>
    <div class="row"><label for="location">Location</label><input id="location" name="location" maxlength="120" value="<?= $field('location') ?>"<?= $aria('location') ?>><?= $err('location') ?></div>
    <div class="row"><label for="budget_usd">Budget (USD)</label><input id="budget_usd" name="budget_usd" type="number" min="0" step="0.01" value="<?= $field('budget_usd') ?>"<?= $aria('budget_usd') ?>><?= $err('budget_usd') ?></div>
    <?php if ($admin): ?>
    <div class="row"><label for="status">Status *</label>
      <select id="status" name="status" required<?= $aria('status') ?>><?php foreach (STATUSES as $k => $label): ?><option value="<?= e($k) ?>"<?= ($row['status'] ?? 'new') === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?= $err('status') ?></div>
    <?php endif; ?>
  </div>
  <div class="row"><label for="message">Project details *</label><textarea id="message" name="message" rows="6" maxlength="1000" required<?= $aria('message') ?>><?= $field('message') ?></textarea><?= $err('message') ?></div>
  <div class="actions"><button class="btn" type="submit"><?= e($submitLabel) ?></button><?php if ($admin): ?><a class="btn btn-ghost" href="index.php">Cancel</a><?php endif; ?></div>
</form>
