<?php require 'config/config.php';
if (!empty($_SESSION['uid'])) redirect('dashboard.php');
$errors = []; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Masukkan email yang valid.';
    elseif ($pw === '') $errors[] = 'Kata sandi wajib diisi.';
    else {
        $u = find_user_by_email($email);
        if (!$u || !password_verify($pw, $u['password'])) $errors[] = 'Email atau kata sandi salah.';
        else { session_regenerate_id(true); $_SESSION['uid'] = $u['id']; redirect('dashboard.php'); }
    }
}
$title = 'Masuk';
$form = '<form method="post" data-validate novalidate>
<input type="hidden" name="csrf" value="' . csrf() . '">
<label>Email<input type="email" name="email" required autofocus value="' . e($email) . '"></label>
<label>Kata sandi<input type="password" name="password" required></label>
<button class="btn primary">Masuk</button>
<p class="muted small">Belum punya akun? <a href="register.php">Daftar</a></p></form>';
require 'includes/auth_layout.php';
