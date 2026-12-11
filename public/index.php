<?php
// [A] Front controller / router sederhana:  index.php?page=<nama>
session_start();
define('BASE_PATH', dirname(__DIR__));

$configFile = BASE_PATH . '/config/config.php';
if (!is_file($configFile)) {
    exit('config/config.php belum ada. Salin dari config/config.example.php lalu sesuaikan.');
}
require $configFile;
require BASE_PATH . '/app/core/Database.php';
require BASE_PATH . '/app/core/helpers.php';

// Muat semua model (seluruh query SQL berada di sini, berkomentar kode soal).
foreach (glob(BASE_PATH . '/app/models/*.php') ?: [] as $berkasModel) {
    require $berkasModel;
}

// Daftar halaman yang diizinkan => judul. Tiap halaman punya app/controllers/<Nama>Controller.php
$halaman = [
    'beranda'    => 'Beranda',
    'struktur'   => 'Struktur Organisasi',
    'pegawai'    => 'Data Pegawai',
    'departemen' => 'Departemen',
    'proyek'     => 'Proyek',
    'penggajian' => 'Penggajian',
];

$page = $_GET['page'] ?? 'beranda';
if (!isset($halaman[$page])) {
    http_response_code(404);
    $page  = '404';
    $judul = 'Halaman tidak ditemukan';
} else {
    $judul = $halaman[$page];
}

ob_start();   // buffer agar controller boleh memanggil redirect() setelah ada output
$controller = BASE_PATH . '/app/controllers/' . ucfirst($page) . 'Controller.php';
if ($page === '404') {
    echo '<div class="alert alert-warning">Halaman yang dicari tidak ada.</div>';
} elseif (is_file($controller)) {
    require $controller;
} else {
    echo '<div class="alert alert-secondary">Halaman <strong>' . e($judul) . '</strong> belum dibuat.</div>';
}
$konten = ob_get_clean();

require BASE_PATH . '/app/views/layout/main.php';
