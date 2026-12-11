<?php
// [B] Helper tampilan dan format Indonesia.

/** Escape output HTML (cegah XSS). Pakai di semua view. */
function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

/** Buat URL halaman: url('pegawai', ['id' => 3]) */
function url(string $page = 'beranda', array $params = []): string
{
    return BASE_URL . '/index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

function redirect(string $page, array $params = []): void
{
    header('Location: ' . url($page, $params));
    exit;
}

/** 2026-11-13 => 13 Nov 2026 */
function format_tanggal(?string $tgl): string
{
    if (!$tgl) { return '–'; }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tgl);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

/** 7650000 => Rp7.650.000 */
function format_rupiah($angka): string
{
    return 'Rp' . number_format((float)$angka, 0, ',', '.');
}

/** Notifikasi sekali tampil. Tipe Bootstrap: success | danger | warning | info */
function flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'][] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function flash_ambil(): array
{
    $daftar = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $daftar;
}

/** Nomor halaman aktif untuk paginasi (GET ?hal=). */
function halaman_saat(): int
{
    return max(1, (int)($_GET['hal'] ?? 1));
}

/** Kata kunci pencarian aktif (GET ?cari=). */
function cari_saat(): string
{
    return trim((string)($_GET['cari'] ?? ''));
}

/** Merender navigasi paginasi Bootstrap. $params disertakan di setiap tautan. */
function render_paginasi(int $total, int $perHalaman, string $page, array $params = []): string
{
    if ($total <= $perHalaman) { return ''; }
    $jmlHal = (int)ceil($total / $perHalaman);
    $saat   = min(halaman_saat(), $jmlHal);
    $html   = '<nav><ul class="pagination pagination-sm">';
    for ($i = 1; $i <= $jmlHal; $i++) {
        $aktif = $i === $saat ? ' active' : '';
        $html .= '<li class="page-item' . $aktif . '"><a class="page-link" href="'
               . e(url($page, array_merge($params, ['hal' => $i]))) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}
