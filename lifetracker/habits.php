<?php require 'config/config.php'; require_login(); require 'includes/stats.php';
$title = 'Habit'; $subtitle = 'Centang kebiasaan yang sudah kamu lakukan hari ini.';
require 'includes/header.php'; ?>
<div class="grid"><?php require 'views/partials/habits.php'; require 'views/partials/week_chart.php'; ?></div>
<?php require 'includes/footer.php';
