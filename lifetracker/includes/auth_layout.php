<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – LifeTracker</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head><body class="auth">
<main class="auth-card">
  <p class="brand">LifeTracker</p>
  <h1><?= e($title) ?></h1>
  <?php if ($f = flash()): ?><div class="alert <?= $f[0] ?>"><?= e($f[1]) ?></div><?php endif; ?>
  <?php foreach ($errors ?? [] as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <?= $form ?>
</main>
<script src="assets/js/app.js"></script>
</body></html>
