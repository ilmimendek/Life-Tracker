<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$title = 'Pengeluaran'; $subtitle = 'Catat setiap pengeluaran kecil supaya totalnya terlihat.'; $showAll = true;
require 'includes/header.php'; require 'views/partials/expenses.php'; require 'includes/footer.php';
