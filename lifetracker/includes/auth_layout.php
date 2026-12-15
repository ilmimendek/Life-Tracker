<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – LifeTracker</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head><body class="auth">
<main class="auth-shell">
  <section class="auth-aside" aria-label="Tentang LifeTracker">
    <a class="auth-brand" href="login.php"><span class="brand-mark">L</span>LifeTracker</a>
    <div class="auth-message">
      <span class="eyebrow">RUANG UNTUK BERTUMBUH</span>
      <h2>Langkah kecil,<br><em>perubahan besar.</em></h2>
      <p>Atur kebiasaan, selesaikan hal penting, dan rawat progresmu setiap hari.</p>
    </div>
    <div class="auth-orbit orbit-one"></div><div class="auth-orbit orbit-two"></div>
    <div class="auth-aside-note"><span>✦</span> Fokus pada progresmu, satu hari dalam satu waktu.</div>
  </section>
  <section class="auth-card">
    <div class="auth-mobile-brand"><span class="brand-mark">L</span>LifeTracker</div>
    <div class="auth-heading"><span class="eyebrow">MULAI HARI INI</span><h1><?= e($title) ?></h1><p class="muted">Sedikit demi sedikit, kamu sedang maju.</p></div>
    <?php if ($f = flash()): ?><div class="alert <?= $f[0] ?>"><?= e($f[1]) ?></div><?php endif; ?>
    <?php foreach ($errors ?? [] as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
    <?= $form ?>
    <p class="auth-footnote">Dibuat untuk membantu rutinitas terasa lebih ringan.</p>
  </section>
</main>
<script src="assets/js/app.js"></script>
</body></html>
