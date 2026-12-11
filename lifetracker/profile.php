<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$u = user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (($_POST['form'] ?? '') === 'profile') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash('error', 'Nama tidak boleh kosong.'); redirect('profile.php'); }
        $u['name'] = $name;
        if (!empty($_FILES['avatar']['name'])) {
            $f = $_FILES['avatar']; $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = $f['error'] === 0 ? mime_content_type($f['tmp_name']) : '';
            if (!isset($ext[$mime]) || $f['size'] > 2 * 1024 * 1024) { flash('error', 'Foto harus JPG, PNG, atau WEBP dan maksimal 2 MB.'); redirect('profile.php'); }
            if (!is_dir(AVATAR_DIR)) mkdir(AVATAR_DIR, 0775, true);
            $file = 'avatar_' . time() . '.' . $ext[$mime];
            move_uploaded_file($f['tmp_name'], AVATAR_DIR . $file);
            if ($u['avatar'] && is_file(__DIR__ . '/' . $u['avatar'])) unlink(__DIR__ . '/' . $u['avatar']);
            $u['avatar'] = 'uploads/avatars/' . $file;
        }
        store_put('user', $u); flash('success', 'Profil disimpan.');
    } else {
        $cur = $_POST['current'] ?? ''; $new = $_POST['password'] ?? '';
        if (!password_verify($cur, $u['password'])) flash('error', 'Kata sandi saat ini salah.');
        elseif (strlen($new) < 6) flash('error', 'Kata sandi baru minimal 6 karakter.');
        elseif ($new !== ($_POST['password2'] ?? '')) flash('error', 'Konfirmasi kata sandi tidak sama.');
        else { $u['password'] = password_hash($new, PASSWORD_DEFAULT); store_put('user', $u); flash('success', 'Kata sandi diganti.'); }
    }
    redirect('profile.php');
}
$title = 'Profil'; $subtitle = e($u['email']);
require 'includes/header.php'; ?>
<div class="grid">
<form method="post" enctype="multipart/form-data" class="panel" data-validate novalidate>
  <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="form" value="profile">
  <h2>Data diri</h2>
  <div class="avatar big" id="avatarPreview"><?php if ($u['avatar']): ?><img src="<?= e($u['avatar']) ?>" alt=""><?php else: ?><?= e(mb_substr($u['name'], 0, 1)) ?><?php endif; ?></div>
  <label>Foto profil<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-preview="avatarPreview"></label>
  <label>Nama<input name="name" required value="<?= e($u['name']) ?>"></label>
  <button class="btn primary">Simpan profil</button>
</form>
<form method="post" class="panel" data-validate novalidate>
  <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="form" value="password">
  <h2>Ganti kata sandi</h2>
  <label>Kata sandi saat ini<input type="password" name="current" required></label>
  <label>Kata sandi baru<input type="password" name="password" required minlength="6"></label>
  <label>Ulangi kata sandi baru<input type="password" name="password2" required data-match="password"></label>
  <button class="btn primary">Ganti kata sandi</button>
</form>
</div>
<?php require 'includes/footer.php';
