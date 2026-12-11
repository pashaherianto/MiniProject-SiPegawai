<?php
// [A] Reset database ke data awal. Jalankan dari folder proyek:
//     php database/reset.php        (XAMPP: C:\xampp\php\php.exe database\reset.php)
// Wajib dijalankan sebelum demo / pengujian ulang, karena 5e hanya boleh dijalankan sekali.
if (PHP_SAPI !== 'cli') { exit('Jalankan lewat terminal.'); }
require __DIR__ . '/../config/config.php';

$pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . (defined('DB_PORT') ? DB_PORT : 3306) . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE          => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => true,   // izinkan banyak perintah dalam satu berkas
]);

foreach (['01_schema_dan_data.sql', '02_tambahan.sql'] as $berkas) {
    $path = __DIR__ . '/' . $berkas;
    if (!is_file($path)) { echo "LEWAT  $berkas (tidak ada)\n"; continue; }
    $stmt = $pdo->query(file_get_contents($path));
    do { /* telusuri semua hasil agar galat di perintah belakang ikut muncul */ } while ($stmt->nextRowset());
    echo "OK     $berkas\n";
}
echo "Selesai. Database " . DB_NAME . " kembali ke data awal.\n";
