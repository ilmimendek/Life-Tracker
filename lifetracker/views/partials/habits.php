<?php $habits = store_get('habits'); $doneToday = store_get('habit_logs')[date('Y-m-d')] ?? []; ?>
<section class="panel">
  <h2>Kebiasaan hari ini</h2>
  <ul class="list">
  <?php foreach ($habits as $h): ?>
    <li><label class="check"><input type="checkbox" data-toggle="habit_toggle" value="<?= $h['id'] ?>" <?= in_array($h['id'], $doneToday) ? 'checked' : '' ?>><span><?= e($h['name']) ?></span></label>
    <button class="del" data-del="habit_del" value="<?= $h['id'] ?>" aria-label="Hapus">×</button></li>
  <?php endforeach; ?>
  <?php if (!$habits): ?><li class="empty">Tambahkan kebiasaan pertamamu, misalnya “Minum 8 gelas air”.</li><?php endif; ?>
  </ul>
  <form class="inline" data-action="habit_add"><input name="name" placeholder="Kebiasaan baru" required><button class="btn">Tambah</button></form>
</section>
