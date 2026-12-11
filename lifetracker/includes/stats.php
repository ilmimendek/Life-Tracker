<?php
// Perhitungan ringkasan: progres harian, streak, pengeluaran, data mingguan.
function day_pct(string $date): int {
    $habits = store_get('habits');
    if (!$habits) return 0;
    $done = array_intersect(store_get('habit_logs')[$date] ?? [], array_column($habits, 'id'));
    return (int) round(count($done) / count($habits) * 100);
}
function streak(): int {
    $logs = store_get('habit_logs'); $d = new DateTime(); $n = 0;
    if (empty($logs[$d->format('Y-m-d')])) $d->modify('-1 day'); // hari ini belum dicentang
    while (!empty($logs[$d->format('Y-m-d')])) { $n++; $d->modify('-1 day'); }
    return $n;
}
function expense_total(string $date): float {
    return array_sum(array_column(array_filter(store_get('expenses'), fn($x) => $x['date'] === $date), 'amount'));
}
function week_days(): array { // Senin–Minggu minggu ini
    $labels = ['Sen','Sel','Rab','Kam','Jum','Sab','Min']; $mon = new DateTime('monday this week'); $out = [];
    foreach ($labels as $i => $l) { $d = (clone $mon)->modify("+$i day")->format('Y-m-d'); $out[$d] = $l; }
    return $out;
}
