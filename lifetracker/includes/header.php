<?php
$u = user(); $page = basename($_SERVER['PHP_SELF'], '.php');
$nav = ['dashboard'=>['Dashboard','◐'],'habits'=>['Habit','✓'],'tasks'=>['Tugas','☰'],
        'expenses'=>['Pengeluaran','Rp'],'journal'=>['Jurnal','✎'],'stats'=>['Statistik','▥'],'profile'=>['Profil','●']];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= csrf() ?>">
<title><?= e($title ?? 'LifeTracker') ?> – LifeTracker</title>
<meta name="theme-color" content="#142720">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head><body class="app">
<aside class="sidebar">
  <a class="brand" href="dashboard.php"><span class="brand-symbol" aria-hidden="true">L</span><span>LifeTracker<small>HARI INI, LEBIH BAIK</small></span></a>
  <nav>
  <?php foreach ($nav as $k => [$label, $ic]): ?>
    <a href="<?= $k ?>.php" class="<?= $page === $k ? 'active' : '' ?>"><span class="ic"><?= $ic ?></span><span><?= $label ?></span></a>
  <?php endforeach; ?>
  </nav>
  <a class="logout" href="logout.php">Keluar</a>
</aside>
<main class="content">
<header class="topbar">
  <div><h1><?= e($title ?? '') ?></h1><p class="muted"><?= e($subtitle ?? '') ?></p></div>
  <div class="topbar-actions">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Ganti tema tampilan" title="Ganti tema tampilan"><span aria-hidden="true">◐</span></button>
    <a href="profile.php" class="avatar"><?php if (!empty($u['avatar'])): ?><img src="<?= e($u['avatar']) ?>" alt="Foto profil"><?php else: ?><?= e(mb_substr($u['name'] ?? 'U', 0, 1)) ?><?php endif; ?></a>
  </div>
</header>
<?php if ($f = flash()): ?><div class="alert <?= $f[0] ?>"><?= e($f[1]) ?></div><?php endif; ?>
