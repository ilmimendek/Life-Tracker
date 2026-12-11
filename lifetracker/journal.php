<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$moods = [1 => '😞', 2 => '😕', 3 => '😐', 4 => '🙂', 5 => '😄'];
$journal = store_get('journal');
$date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '') ? $_GET['date'] : date('Y-m-d');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $date = $_POST['date']; $mood = (int) ($_POST['mood'] ?? 0); $text = trim($_POST['text'] ?? '');
    if (!isset($moods[$mood])) flash('error', 'Pilih mood terlebih dahulu.');
    else { $journal[$date] = ['mood' => $mood, 'text' => mb_substr($text, 0, 2000)]; krsort($journal); store_put('journal', $journal); flash('success', 'Jurnal tersimpan.'); }
    redirect("journal.php?date=$date");
}
$entry = $journal[$date] ?? ['mood' => 0, 'text' => ''];
$title = 'Jurnal'; $subtitle = 'Satu catatan singkat setiap hari.';
require 'includes/header.php'; ?>
<div class="grid">
<form method="post" class="panel">
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <h2>Refleksi</h2>
  <label>Tanggal<input type="date" name="date" value="<?= $date ?>" max="<?= date('Y-m-d') ?>" onchange="location='journal.php?date='+this.value"></label>
  <fieldset class="moods"><legend>Bagaimana perasaanmu?</legend>
  <?php foreach ($moods as $v => $m): ?><label><input type="radio" name="mood" value="<?= $v ?>" <?= $entry['mood'] == $v ? 'checked' : '' ?>><span><?= $m ?></span></label><?php endforeach; ?>
  </fieldset>
  <label>Apa yang berjalan baik? Apa yang ingin diperbaiki?<textarea name="text" rows="6" maxlength="2000"><?= e($entry['text']) ?></textarea></label>
  <button class="btn primary">Simpan jurnal</button>
</form>
<section class="panel">
  <h2>Catatan terakhir</h2>
  <ul class="list">
  <?php foreach (array_slice($journal, 0, 10, true) as $d => $j): ?>
    <li><a class="grow" href="?date=<?= $d ?>"><span class="mood"><?= $moods[$j['mood']] ?></span> <?= date('d M Y', strtotime($d)) ?><small><?= e(mb_strimwidth($j['text'], 0, 70, '…')) ?></small></a></li>
  <?php endforeach; ?>
  <?php if (!$journal): ?><li class="empty">Belum ada jurnal. Mulai dengan satu kalimat hari ini.</li><?php endif; ?>
  </ul>
</section>
</div>
<?php require 'includes/footer.php';
