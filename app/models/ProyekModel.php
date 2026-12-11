<?php
// [A] Model proyek: daftar dengan tim & jam kerja (5d), multi-proyek (5i), CRUD.
class ProyekModel
{
    /**
     * Daftar proyek untuk halaman Proyek (dengan pencarian & paginasi).
     * Kolom jumlah_tim/total_jam berasal dari pola Soal 5d (LEFT JOIN agar
     * proyek tanpa anggota tetap tampil dengan nilai 0).
     */
    public static function daftar(string $cari = '', int $limit = 10, int $offset = 0): array
    {
        $sql = "/* Soal 5d: jumlah anggota tim & total jam kerja (di sini LEFT JOIN agar 0 ikut tampil) */
                SELECT pr.id_proyek, pr.nama_proyek, pr.id_dept, pr.anggaran, d.nama_dept,
                       COUNT(DISTINCT pt.id_pegawai) AS jumlah_tim,
                       COALESCE(SUM(pt.jam_kerja), 0) AS total_jam
                FROM proyek pr
                INNER JOIN departemen d ON d.id_dept = pr.id_dept
                LEFT JOIN penugasan pt  ON pt.id_proyek = pr.id_proyek";
        $params = [];
        if ($cari !== '') {
            $sql .= ' WHERE (pr.nama_proyek LIKE ? OR d.nama_dept LIKE ?)';
            $params[] = "%{$cari}%";
            $params[] = "%{$cari}%";
        }
        $sql .= " GROUP BY pr.id_proyek, pr.nama_proyek, pr.id_dept, pr.anggaran, d.nama_dept
                  ORDER BY pr.id_proyek
                  LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        return Database::semua($sql, $params);
    }

    public static function hitung(string $cari = ''): int
    {
        $sql = 'SELECT COUNT(*) AS jml FROM proyek pr INNER JOIN departemen d ON d.id_dept = pr.id_dept';
        $params = [];
        if ($cari !== '') {
            $sql .= ' WHERE (pr.nama_proyek LIKE ? OR d.nama_dept LIKE ?)';
            $params[] = "%{$cari}%";
            $params[] = "%{$cari}%";
        }
        return (int)(Database::satu($sql, $params)['jml'] ?? 0);
    }

    /** Soal 5d: tim proyek — jumlah anggota & total jam (INNER JOIN seperti latihan). */
    public static function rekapTim(): array
    {
        return Database::semua(
            "/* Soal 5d: jumlah anggota tim & total jam kerja per proyek */
             SELECT pr.nama_proyek,
                    COUNT(DISTINCT pt.id_pegawai) AS jumlah_tim,
                    SUM(pt.jam_kerja)             AS total_jam
             FROM proyek pr
             INNER JOIN penugasan pt ON pt.id_proyek = pr.id_proyek
             GROUP BY pr.id_proyek, pr.nama_proyek
             ORDER BY total_jam DESC"
        );
    }

    /** Daftar anggota tim satu proyek (untuk kartu detail & kelola penugasan). */
    public static function tim(int $idProyek): array
    {
        return Database::semua(
            'SELECT pt.id_pegawai, p.nama, p.jabatan, pt.jam_kerja
             FROM penugasan pt
             INNER JOIN pegawai p ON p.id_pegawai = pt.id_pegawai
             WHERE pt.id_proyek = ?
             ORDER BY p.nama',
            [$idProyek]
        );
    }

    /** Soal 5i: pegawai yang terlibat di lebih dari 2 proyek (HAVING). */
    public static function multiProyek(): array
    {
        return Database::semua(
            "/* Soal 5i: pegawai di lebih dari 2 proyek */
             SELECT p.nama, p.jabatan,
                    COUNT(pt.id_proyek) AS jumlah_proyek,
                    SUM(pt.jam_kerja)   AS total_jam
             FROM pegawai p
             INNER JOIN penugasan pt ON pt.id_pegawai = p.id_pegawai
             GROUP BY p.id_pegawai, p.nama, p.jabatan
             HAVING COUNT(pt.id_proyek) > 2
             ORDER BY jumlah_proyek DESC"
        );
    }

    public static function semua(): array
    {
        return Database::semua(
            'SELECT pr.id_proyek, pr.nama_proyek, pr.id_dept, pr.anggaran, d.nama_dept
             FROM proyek pr INNER JOIN departemen d ON d.id_dept = pr.id_dept
             ORDER BY pr.nama_proyek'
        );
    }

    public static function ambil(int $id): ?array
    {
        return Database::satu(
            'SELECT id_proyek, nama_proyek, id_dept, anggaran FROM proyek WHERE id_proyek = ?',
            [$id]
        );
    }

    public static function simpan(string $nama, int $idDept, float $anggaran, ?int $id = null): void
    {
        if ($id === null) {
            // DDL latihan tanpa AUTO_INCREMENT: id baru = MAX + 1.
            $idBaru = (int)(Database::satu('SELECT COALESCE(MAX(id_proyek), 200) + 1 AS id FROM proyek')['id'] ?? 201);
            Database::query(
                'INSERT INTO proyek (id_proyek, nama_proyek, id_dept, anggaran) VALUES (?, ?, ?, ?)',
                [$idBaru, $nama, $idDept, $anggaran]
            );
            return;
        }
        Database::query(
            'UPDATE proyek SET nama_proyek = ?, id_dept = ?, anggaran = ? WHERE id_proyek = ?',
            [$nama, $idDept, $anggaran, $id]
        );
    }

    public static function hapus(int $id): void
    {
        Database::query('DELETE FROM proyek WHERE id_proyek = ?', [$id]);
    }

    /** Penanganan FK ramah: proyek dengan penugasan tidak boleh dihapus langsung. */
    public static function jumlahPenugasan(int $id): int
    {
        $r = Database::satu('SELECT COUNT(*) AS jml FROM penugasan WHERE id_proyek = ?', [$id]);
        return (int)($r['jml'] ?? 0);
    }
}
