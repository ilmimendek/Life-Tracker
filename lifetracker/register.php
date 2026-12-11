<?php require 'config/config.php';
if (!empty($_SESSION['uid'])) redirect('dashboard.php');
$errors = []; $old = ['name' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $old = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['password2'] ?? '';
    if ($old['name'] === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email belum benar, contoh: nama@email.com';
    if (strlen($pw) < 6) $errors[] = 'Kata sandi minimal 6 karakter.';
    if ($pw !== $pw2) $errors[] = 'Konfirmasi kata sandi tidak sama.';
    if (!$errors) {
        if (find_user_by_email($old['email'])) {
            $errors[] = 'Email tersebut sudah terdaftar.';
        } else {
            create_user($old['name'], $old['email'], $pw);
            flash('success', 'Akun berhasil dibuat. Silakan masuk.');
            redirect('login.php');
        }
    }
}
$title = 'Buat akun';
$form = '<form method="post" data-validate novalidate>
<input type="hidden" name="csrf" value="' . csrf() . '">
<label>Nama<input name="name" required value="' . e($old['name']) . '"></label>
<label>Email<input type="email" name="email" required value="' . e($old['email']) . '"></label>
<label>Kata sandi<input type="password" name="password" required minlength="6"></label>
<label>Ulangi kata sandi<input type="password" name="password2" required data-match="password"></label>
<button class="btn primary">Buat akun</button>
<p class="muted small">Sudah punya akun? <a href="login.php">Masuk</a></p></form>';
require 'includes/auth_layout.php';
