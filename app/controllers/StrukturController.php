<?php
// [B] Controller Struktur Organisasi: bagan atasan–bawahan (5a) + rentang kendali (5f).
$bagan  = StrukturModel::bagan();
$kendali = StrukturModel::rentangKendali();

require BASE_PATH . '/app/views/struktur/index.php';
