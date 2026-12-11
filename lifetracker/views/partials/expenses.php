<?php
$all = $showAll ?? false; $today = date('Y-m-d');
$items = array_reverse(array_filter(store_get('expenses'), fn($x) => $all || $x['date'] === $today));
?>
<section class="panel">
  <h2><?= $all ? 'Riwayat pengeluaran' : 'Pengeluaran hari ini' ?></h2>
  <ul class="list">
  <?php foreach ($items as $x): ?>
    <li><span class="grow"><?= e($x['desc']) ?><?php if ($all): ?><small><?= date('d M Y', strtotime($x['date'])) ?></small><?php endif; ?></span>
    <strong><?= rupiah($x['amount']) ?></strong>
    <button class="del" data-del="expense_del" value="<?= $x['id'] ?>" aria-label="Hapus">×</button></li>
  <?php endforeach; ?>
  <?php if (!$items): ?><li class="empty">Belum ada catatan pengeluaran.</li><?php endif; ?>
  </ul>
  <p class="total">Total hari ini <strong data-sum="expense"><?= rupiah(expense_total($today)) ?></strong></p>
  <form class="inline" data-action="expense_add">
    <input name="desc" placeholder="Keterangan" required><input name="amount" inputmode="numeric" placeholder="Nominal" required><button class="btn">Catat</button>
  </form>
</section>
