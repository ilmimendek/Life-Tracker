<?php
$rank = ['tinggi' => 0, 'sedang' => 1, 'rendah' => 2];
$tasks = store_get('tasks');
usort($tasks, fn($a, $b) => [$a['done'], $rank[$a['priority']], $a['due'] ?: '9999'] <=> [$b['done'], $rank[$b['priority']], $b['due'] ?: '9999']);
?>
<section class="panel">
  <h2>Tugas prioritas</h2>
  <ul class="list">
  <?php foreach ($tasks as $t): $late = !$t['done'] && $t['due'] && $t['due'] < date('Y-m-d'); ?>
    <li class="<?= $t['done'] ? 'done' : '' ?>">
      <label class="check"><input type="checkbox" data-toggle="task_toggle" value="<?= $t['id'] ?>" <?= $t['done'] ? 'checked' : '' ?>>
      <span><?= e($t['title']) ?><small class="<?= $late ? 'late' : '' ?>"><?= $t['due'] ? ($late ? 'Terlambat · ' : 'Tenggat ') . date('d M', strtotime($t['due'])) : 'Tanpa tenggat' ?></small></span></label>
      <span class="tag <?= $t['priority'] ?>"><?= ucfirst($t['priority']) ?></span>
      <button class="del" data-del="task_del" value="<?= $t['id'] ?>" aria-label="Hapus">×</button>
    </li>
  <?php endforeach; ?>
  <?php if (!$tasks): ?><li class="empty">Belum ada tugas. Tulis satu hal penting untuk hari ini.</li><?php endif; ?>
  </ul>
  <form class="inline wrap" data-action="task_add">
    <input name="title" placeholder="Tugas baru" required>
    <select name="priority"><option value="tinggi">Tinggi</option><option value="sedang" selected>Sedang</option><option value="rendah">Rendah</option></select>
    <input type="date" name="due"><button class="btn">Tambah</button>
  </form>
</section>
