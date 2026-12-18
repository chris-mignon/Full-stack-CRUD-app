<?php /* Expects: $title (string), optional $public (bool) */ $f = flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Inquiries') ?> | DeshAloof Productions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  <a class="brand" href="<?= is_admin() ? 'index.php' : 'inquire.php' ?>"><span class="brand-mark">D.</span><span>DESHALOOF<small>INQUIRY DESK</small></span></a>
  <nav class="main-nav" aria-label="Main navigation">
    <?php if (is_admin()): ?>
      <a href="index.php">Inquiries</a><a href="create.php">Add inquiry</a><a href="inquire.php">Public form</a>
      <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="linkbtn" type="submit">Log out</button></form>
    <?php else: ?>
      <a href="inquire.php">Send an inquiry</a><a href="login.php">Admin login</a>
    <?php endif; ?>
  </nav>
</header>
<main id="main" class="wrap">
<?php if ($f): ?><p class="flash flash-<?= e($f[1]) ?>" role="status"><?= e($f[0]) ?></p><?php endif; ?>
