<section class="panel">
  <h2>Konsistensi 7 hari</h2>
  <div class="bars">
  <?php foreach (week_days() as $d => $l): $p = day_pct($d); ?>
    <div class="bar <?= $d === date('Y-m-d') ? 'today' : '' ?>" title="<?= $p ?>%"><i style="height:<?= max($p, 3) ?>%"></i><span><?= $l ?></span></div>
  <?php endforeach; ?>
  </div>
</section>
