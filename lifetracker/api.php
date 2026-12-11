<?php
// Endpoint AJAX untuk habit, tugas, dan pengeluaran.
require 'config/config.php'; require 'includes/stats.php';
header('Content-Type: application/json');
if (empty($_SESSION['uid'])) { http_response_code(401); exit('{"ok":false,"msg":"Sesi habis, silakan masuk lagi."}'); }
check_csrf();
function fail(string $m) { echo json_encode(['ok' => false, 'msg' => $m]); exit; }
function without(string $store, string $id) { store_put($store, array_values(array_filter(store_get($store), fn($x) => $x['id'] !== $id))); }

$a = $_POST['action'] ?? ''; $id = $_POST['id'] ?? ''; $today = date('Y-m-d'); $reload = true;
switch ($a) {
    case 'habit_add':
        $n = trim($_POST['name'] ?? ''); if ($n === '') fail('Nama kebiasaan wajib diisi.');
        $h = store_get('habits'); $h[] = ['id' => uniqid(), 'name' => $n]; store_put('habits', $h); break;
    case 'habit_del': without('habits', $id); break;
    case 'habit_toggle':
        $l = store_get('habit_logs'); $d = $l[$today] ?? [];
        $l[$today] = in_array($id, $d) ? array_values(array_diff($d, [$id])) : [...$d, $id];
        store_put('habit_logs', $l); $reload = false; break;
    case 'task_add':
        $t = trim($_POST['title'] ?? ''); if ($t === '') fail('Judul tugas wajib diisi.');
        $p = in_array($_POST['priority'] ?? '', ['tinggi','sedang','rendah']) ? $_POST['priority'] : 'sedang';
        $tasks = store_get('tasks');
        $tasks[] = ['id' => uniqid(), 'title' => $t, 'priority' => $p, 'due' => $_POST['due'] ?? '', 'done' => false, 'done_at' => null];
        store_put('tasks', $tasks); break;
    case 'task_toggle':
        store_put('tasks', array_map(function ($x) use ($id, $today) {
            if ($x['id'] === $id) { $x['done'] = !$x['done']; $x['done_at'] = $x['done'] ? $today : null; } return $x;
        }, store_get('tasks'))); $reload = false; break;
    case 'task_del': without('tasks', $id); break;
    case 'expense_add':
        $desc = trim($_POST['desc'] ?? ''); $amt = (float) str_replace('.', '', $_POST['amount'] ?? '0');
        if ($desc === '' || $amt <= 0) fail('Isi keterangan dan nominal lebih dari 0.');
        $ex = store_get('expenses'); $ex[] = ['id' => uniqid(), 'date' => $today, 'desc' => $desc, 'amount' => $amt];
        store_put('expenses', $ex); break;
    case 'expense_del': without('expenses', $id); break;
    default: fail('Aksi tidak dikenal.');
}
echo json_encode(['ok' => true, 'reload' => $reload, 'pct' => day_pct($today), 'streak' => streak(), 'expense' => rupiah(expense_total($today))]);
