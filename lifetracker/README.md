# LifeTracker

Aplikasi pelacak kebiasaan, tugas, pengeluaran, dan jurnal dengan akun multi-pengguna.
PHP 8+ native, MySQL, CSS, dan JS tanpa framework.
Dashboard dilengkapi timer Pomodoro; daftar tugas mendukung pencarian, filter status,
dan pintasan `/` untuk langsung mencari.

## Menyiapkan database

Pastikan MySQL dan ekstensi PHP `pdo_mysql` tersedia, lalu dari folder `lifetracker` impor skema. Di Command Prompt:

    mysql -u root -p < database.sql

Di PowerShell:

    Get-Content .\database.sql -Raw | mysql -u root -p

Contoh pengguna yang dibuat:

| Nama | Email | Kata sandi |
| --- | --- | --- |
| Ilmi | ilmi@example.com | password |
| Fuad | fuad@example.com | password |
| Andi | andi@example.com | password |

Semua akun contoh memakai kata sandi `password`; ganti setelah masuk.
Impor database memakai `INSERT IGNORE`, sehingga akun yang sudah ada tidak ditimpa.
Jika database berisi hash kata sandi seed lama yang tidak valid, impor akan
memperbaikinya hanya untuk akun contoh yang belum pernah mengganti kata sandi.

Konfigurasi database dimuat dari file `.env` di folder `lifetracker` (atau dari
environment PHP). Untuk pengembangan lokal, gunakan `DB_HOST=127.0.0.1`,
`DB_PORT=3306`, `DB_NAME=life_tracker`, `DB_USER=root`, dan `DB_PASSWORD=`
atau sesuaikan dengan instalasi MySQL lokal. Environment dari server memiliki
prioritas atas nilai di `.env`; jangan commit file `.env` ke repository.

## Menjalankan aplikasi

    cd lifetracker
    php -S localhost:8000 -t . index.php
Buka http://localhost:8000 lalu masuk dengan salah satu akun contoh atau daftar akun baru.
Data aplikasi disimpan terpisah untuk setiap pengguna di tabel `app_data`.
