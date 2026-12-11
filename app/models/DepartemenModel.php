<?php
// [A] Model departemen: statistik gaji (5b), tanpa pegawai (5c), proyek & anggaran (5h), CRUD.
class DepartemenModel
{
    /**
     * Soal 5b: rata-rata, maksimum, minimum gaji per departemen.
     * HAVING sesuai soal latihan: rata-rata gaji di atas 8.000.000.
     */
    public static function statistikGaji(): array
    {
        return Database::semua(
            "/* Soal 5b: agregat gaji per departemen + HAVING rata-rata > 8000000 */
             SELECT d.nama_dept, d.lokasi,
                    COUNT(p.id_pegawai)          AS jumlah_pegawai,
                    ROUND(AVG(p.gaji))           AS rata_gaji,
                    MAX(p.gaji)                  AS gaji_maks,
                    MIN(p.gaji)                  AS gaji_min
             FROM departemen d
             INNER JOIN pegawai p ON p.id_dept = d.id_dept
             GROUP BY d.id_dept, d.nama_dept, d.lokasi
             HAVING AVG(p.gaji) > 8000000
             ORDER BY rata_gaji DESC"
        );
    }

    /** Soal 5c: departemen yang belum memiliki pegawai (LEFT JOIN + IS NULL). */
    public static function tanpaPegawai(): array
    {
        return Database::semua(
            "/* Soal 5c: departemen tanpa pegawai */
             SELECT d.id_dept, d.nama_dept, d.lokasi
             FROM departemen d
             LEFT JOIN pegawai p ON p.id_dept = d.id_dept
             WHERE p.id_dept IS NULL
             ORDER BY d.nama_dept"
        );
    }

    /**
     * Soal 5h: jumlah proyek & total anggaran tiap departemen, termasuk nilai 0
     * (LEFT JOIN + IFNULL/COALESCE). Bentuknya sama dengan latihan: hanya
     * departemen yang di-LEFT JOIN proyek, agar SUM tidak terpengaruh tabel lain.
     */
    public static function ringkasanProyek(): array
    {
        $baris = Database::semua(
            "/* Soal 5h: jumlah proyek & anggaran per departemen termasuk 0 */
             SELECT d.id_dept, d.nama_dept, d.lokasi,
                    COUNT(pr.id_proyek)           AS jumlah_proyek,
                    COALESCE(SUM(pr.anggaran), 0) AS total_anggaran
             FROM departemen d
             LEFT JOIN proyek pr ON pr.id_dept = d.id_dept
             GROUP BY d.id_dept, d.nama_dept, d.lokasi
             ORDER BY d.nama_dept"
        );
        // Kolom jumlah pegawai untuk penanda 5c (query pembantu, bukan query soal).
        $jml = [];
        foreach (Database::semua('SELECT id_dept, COUNT(*) AS jml FROM pegawai GROUP BY id_dept') as $r) {
            $jml[(int)$r['id_dept']] = (int)$r['jml'];
        }
        foreach ($baris as &$b) {
            $b['jumlah_pegawai'] = $jml[(int)$b['id_dept']] ?? 0;
        }
        return $baris;
    }

    public static function semua(): array
    {
        return Database::semua('SELECT id_dept, nama_dept, lokasi FROM departemen ORDER BY nama_dept');
    }

    public static function ambil(int $id): ?array
    {
        return Database::satu('SELECT id_dept, nama_dept, lokasi FROM departemen WHERE id_dept = ?', [$id]);
    }

    public static function simpan(string $nama, string $lokasi, ?int $id = null): void
    {
        if ($id === null) {
            // DDL latihan tanpa AUTO_INCREMENT: id baru = MAX + 1.
            $idBaru = (int)(Database::satu('SELECT COALESCE(MAX(id_dept), 0) + 1 AS id FROM departemen')['id'] ?? 1);
            Database::query('INSERT INTO departemen (id_dept, nama_dept, lokasi) VALUES (?, ?, ?)', [$idBaru, $nama, $lokasi]);
            return;
        }
        Database::query('UPDATE departemen SET nama_dept = ?, lokasi = ? WHERE id_dept = ?', [$nama, $lokasi, $id]);
    }

    public static function hapus(int $id): void
    {
        Database::query('DELETE FROM departemen WHERE id_dept = ?', [$id]);
    }

    /** Penanganan FK ramah: cek sebelum hapus. */
    public static function jumlahPegawai(int $id): int
    {
        $r = Database::satu('SELECT COUNT(*) AS jml FROM pegawai WHERE id_dept = ?', [$id]);
        return (int)($r['jml'] ?? 0);
    }

    public static function jumlahProyek(int $id): int
    {
        $r = Database::satu('SELECT COUNT(*) AS jml FROM proyek WHERE id_dept = ?', [$id]);
        return (int)($r['jml'] ?? 0);
    }
}
