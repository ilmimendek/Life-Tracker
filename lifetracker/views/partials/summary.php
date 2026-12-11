<?php $pct = day_pct(date('Y-m-d')); ?>
<section class="summary">
  <div class="ring" style="--p:<?= $pct ?>"><strong data-sum="pct"><?= $pct ?>%</strong><span>selesai hari ini</span></div>
  <div class="stat"><strong data-sum="streak"><?= streak() ?></strong><span>hari streak berturut-turut</span></div>
  <div class="stat"><strong data-sum="expense"><?= rupiah(expense_total(date('Y-m-d'))) ?></strong><span>pengeluaran hari ini</span></div>
</section>
