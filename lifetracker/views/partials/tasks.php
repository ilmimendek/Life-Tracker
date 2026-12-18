<?php
$rank = ['tinggi' => 0, 'sedang' => 1, 'rendah' => 2];
$tasks = store_get('tasks');
usort($tasks, fn($a, $b) => [$a['done'], $rank[$a['priority']], $a['due'] ?: '9999'] <=> [$b['done'], $rank[$b['priority']], $b['due'] ?: '9999']);
$pendingCount = count(array_filter($tasks, fn($task) => !$task['done']));
$doneCount = count($tasks) - $pendingCount;
?>
<section class="panel">
  <div class="task-heading"><div><span class="eyebrow">LANGKAH BERIKUTNYA</span><h2>Tugas prioritas</h2></div><span class="task-total"><?= count($tasks) ?> tugas</span></div>
  <?php if ($tasks): ?>
  <div class="task-tools">
    <label class="task-search"><span aria-hidden="true">⌕</span><input type="search" data-task-search placeholder="Cari tugas..." aria-label="Cari tugas"><kbd>/</kbd></label>
    <div class="task-filters" role="group" aria-label="Filter tugas">
      <button type="button" class="active" data-task-filter="all" aria-pressed="true">Semua <span data-task-filter-count="all"><?= count($tasks) ?></span></button>
      <button type="button" data-task-filter="pending" aria-pressed="false">Aktif <span data-task-filter-count="pending"><?= $pendingCount ?></span></button>
      <button type="button" data-task-filter="done" aria-pressed="false">Selesai <span data-task-filter-count="done"><?= $doneCount ?></span></button>
    </div>
  </div>
  <p class="task-count" data-task-count aria-live="polite"><?= count($tasks) ?> tugas ditampilkan</p>
  <?php endif; ?>
  <ul class="list" data-task-list>
  <?php foreach ($tasks as $t): $late = !$t['done'] && $t['due'] && $t['due'] < date('Y-m-d'); ?>
    <li class="<?= $t['done'] ? 'done' : '' ?>" data-task-item data-task-done="<?= $t['done'] ? 'true' : 'false' ?>">
      <label class="check"><input type="checkbox" data-toggle="task_toggle" value="<?= $t['id'] ?>" <?= $t['done'] ? 'checked' : '' ?>>
      <span><?= e($t['title']) ?><small class="<?= $late ? 'late' : '' ?>"><?= $t['due'] ? ($late ? 'Terlambat · ' : 'Tenggat ') . date('d M', strtotime($t['due'])) : 'Tanpa tenggat' ?></small></span></label>
      <span class="tag <?= $t['priority'] ?>"><?= ucfirst($t['priority']) ?></span>
      <button class="del" data-del="task_del" value="<?= $t['id'] ?>" aria-label="Hapus">×</button>
    </li>
  <?php endforeach; ?>
  <?php if (!$tasks): ?><li class="empty">Belum ada tugas. Tulis satu hal penting untuk hari ini.</li><?php endif; ?>
  <?php if ($tasks): ?><li class="empty task-filter-empty" data-task-empty-results hidden>Tidak ada tugas yang cocok. Coba kata kunci atau filter lain.</li><?php endif; ?>
  </ul>
  <form class="inline wrap" data-action="task_add">
    <input name="title" placeholder="Tugas baru" required>
    <select name="priority"><option value="tinggi">Tinggi</option><option value="sedang" selected>Sedang</option><option value="rendah">Rendah</option></select>
    <input type="date" name="due"><button class="btn">Tambah</button>
  </form>
</section>
