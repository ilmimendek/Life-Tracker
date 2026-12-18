<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$title = 'Halo, ' . (user()['name'] ?? '');
$subtitle = $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');
require 'includes/header.php';
?>
<section class="dashboard-intro" aria-label="Pesan hari ini">
  <div><span class="eyebrow">RUANG KECIL UNTUK PROGRES BESAR</span><p>Pelan-pelan juga tetap maju. Mulai dari satu hal hari ini.</p></div>
  <div class="intro-actions"><a href="#focus">Mulai sesi fokus <span aria-hidden="true">→</span></a><span class="intro-spark" aria-hidden="true">✦</span></div>
</section>
<?php
require 'views/partials/summary.php'; ?>
<div class="grid">
  <?php require 'views/partials/focus.php'; ?>
  <?php require 'views/partials/habits.php'; ?>
  <?php require 'views/partials/tasks.php'; ?>
  <?php require 'views/partials/expenses.php'; ?>
  <?php require 'views/partials/week_chart.php'; ?>
</div>
<?php require 'includes/footer.php';
