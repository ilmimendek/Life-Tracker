<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$days = week_days(); $journal = store_get('journal'); $moods = [1 => '😞', 2 => '😕', 3 => '😐', 4 => '🙂', 5 => '😄'];
$tasks = store_get('tasks'); $rows = []; $sumPct = $sumExp = $tasksDone = 0; $moodVals = [];
foreach ($days as $d => $l) {
    $p = day_pct($d); $x = expense_total($d); $t = count(array_filter($tasks, fn($k) => ($k['done_at'] ?? null) === $d));
    $m = $journal[$d]['mood'] ?? null; if ($m) $moodVals[] = $m;
    $rows[] = compact('d', 'l', 'p', 'x', 't', 'm'); $sumPct += $p; $sumExp += $x; $tasksDone += $t;
}
$title = 'Statistik'; $subtitle = 'Minggu ini, Senin sampai Minggu.';
require 'includes/header.php'; ?>
<section class="summary">
  <div class="stat"><strong><?= round($sumPct / 7) ?>%</strong><span>rata-rata habit</span></div>
  <div class="stat"><strong><?= $tasksDone ?></strong><span>tugas selesai</span></div>
  <div class="stat"><strong><?= rupiah($sumExp) ?></strong><span>total pengeluaran</span></div>
  <div class="stat"><strong><?= $moodVals ? $moods[(int) round(array_sum($moodVals) / count($moodVals))] : '–' ?></strong><span>mood rata-rata</span></div>
</section>
<div class="grid">
<?php require 'views/partials/week_chart.php'; ?>
<section class="panel"><h2>Rincian harian</h2><div class="scroll"><table>
  <thead><tr><th>Hari</th><th>Habit</th><th>Tugas</th><th>Pengeluaran</th><th>Mood</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td><?= $r['l'] ?> <small><?= date('d/m', strtotime($r['d'])) ?></small></td><td><?= $r['p'] ?>%</td><td><?= $r['t'] ?></td><td><?= rupiah($r['x']) ?></td><td><?= $r['m'] ? $moods[$r['m']] : '–' ?></td></tr><?php endforeach; ?>
  </tbody></table></div></section>
</div>
<?php require 'includes/footer.php';
