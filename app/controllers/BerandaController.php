<?php
// [B] Controller halaman Beranda (dasbor).
$ringkasan = DashboardModel::ringkasan();
$gajiDept  = DashboardModel::gajiPerDepartemen();
$proyekTop = DashboardModel::proyekTerbesar();

require BASE_PATH . '/app/views/beranda/index.php';
