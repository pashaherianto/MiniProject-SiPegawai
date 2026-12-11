<?php
// [A] Salin file ini menjadi config.php lalu sesuaikan. config.php tidak di-commit.
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);   // ganti bila MySQL/MariaDB berjalan di port lain
define('DB_NAME', 'db_kepegawaian');
define('DB_USER', 'root');
define('DB_PASS', '');

// Alamat dasar aplikasi (folder public/ di htdocs XAMPP)
define('BASE_URL', '/sipegawai/public');

// Mode demo: tanggal acuan tetap 2026-11-13. Mode produksi: tanggal hari ini.
define('MODE_DEMO', true);
define('TANGGAL_ACUAN', MODE_DEMO ? '2026-11-13' : date('Y-m-d'));
