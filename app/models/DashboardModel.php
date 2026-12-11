<?php
// [A] Model beranda: kartu ringkasan + data grafik Chart.js.
class DashboardModel
{
    /** Kartu ringkasan dasbor. */
    public static function ringkasan(): array
    {
        return [
            'pegawai'    => (int)(Database::satu('SELECT COUNT(*) AS jml FROM pegawai')['jml'] ?? 0),
            'departemen' => (int)(Database::satu('SELECT COUNT(*) AS jml FROM departemen')['jml'] ?? 0),
            'proyek'     => (int)(Database::satu('SELECT COUNT(*) AS jml FROM proyek')['jml'] ?? 0),
            'penugasan'  => (int)(Database::satu('SELECT COUNT(*) AS jml FROM penugasan')['jml'] ?? 0),
            'beban_gaji' => (float)(Database::satu('SELECT COALESCE(SUM(gaji), 0) AS total FROM pegawai')['total'] ?? 0),
        ];
    }

    /** Data grafik: total beban gaji per departemen (agregasi → kartu & grafik). */
    public static function gajiPerDepartemen(): array
    {
        return Database::semua(
            'SELECT d.nama_dept, COALESCE(SUM(p.gaji), 0) AS total_gaji
             FROM departemen d
             LEFT JOIN pegawai p ON p.id_dept = d.id_dept
             GROUP BY d.id_dept, d.nama_dept
             ORDER BY total_gaji DESC'
        );
    }

    /** Proyek dengan anggaran terbesar untuk sorotan dasbor. */
    public static function proyekTerbesar(int $limit = 5): array
    {
        return Database::semua(
            'SELECT pr.nama_proyek, pr.anggaran, d.nama_dept,
                    COUNT(DISTINCT pt.id_pegawai) AS jumlah_tim
             FROM proyek pr
             INNER JOIN departemen d ON d.id_dept = pr.id_dept
             LEFT JOIN penugasan pt ON pt.id_proyek = pr.id_proyek
             GROUP BY pr.id_proyek, pr.nama_proyek, pr.anggaran, d.nama_dept
             ORDER BY pr.anggaran DESC
             LIMIT ?',
            [$limit]
        );
    }
}
