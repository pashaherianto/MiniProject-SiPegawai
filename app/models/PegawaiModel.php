<?php
// [A] Model pegawai. Sumber daftar: view v_pegawai_dept (dibuat di 02_tambahan.sql).
class PegawaiModel
{
    /**
     * Daftar pegawai untuk halaman Pegawai.
     * Soal 5a: kolom atasan dari LEFT self join, COALESCE untuk yang tanpa atasan.
     * Kolom jumlah_proyek dipakai penanda 5g ("tanpa proyek") pada wireframe 5.1.
     * Mendukung pencarian, filter departemen, paginasi.
     */
    public static function daftar(string $cari = '', ?int $idDept = null, int $limit = 10, int $offset = 0): array
    {
        $sql = "/* Soal 5a: nama atasan via LEFT self join + COALESCE
                |  Soal 5g: LEFT JOIN penugasan -> COUNT = 0 berarti pegawai tanpa proyek */
                SELECT v.id_pegawai, v.nama, v.jabatan, v.gaji, v.nama_dept, v.id_dept, v.id_atasan,
                       COALESCE(a.nama, '-') AS atasan, a.gaji AS gaji_atasan,
                       COUNT(pt.id_proyek) AS jumlah_proyek
                FROM v_pegawai_dept v
                LEFT JOIN pegawai a    ON a.id_pegawai = v.id_atasan
                LEFT JOIN penugasan pt ON pt.id_pegawai = v.id_pegawai";
        $params = [];
        $sql .= self::kondisiFilter($cari, $idDept, $params);
        $sql .= " GROUP BY v.id_pegawai, v.nama, v.jabatan, v.gaji, v.nama_dept, v.id_dept, v.id_atasan, a.nama, a.gaji
                  ORDER BY v.id_pegawai
                  LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        return Database::semua($sql, $params);
    }

    /** Jumlah baris untuk paginasi (filter sama dengan daftar()). */
    public static function hitung(string $cari = '', ?int $idDept = null): int
    {
        $sql = 'SELECT COUNT(*) AS jml FROM v_pegawai_dept v';
        $params = [];
        $sql .= self::kondisiFilter($cari, $idDept, $params);
        return (int)(Database::satu($sql, $params)['jml'] ?? 0);
    }

    private static function kondisiFilter(string $cari, ?int $idDept, array &$params): string
    {
        $sql = '';
        if ($cari !== '') {
            $sql .= ' WHERE (v.nama LIKE ? OR v.jabatan LIKE ?)';
            $params[] = "%{$cari}%";
            $params[] = "%{$cari}%";
        }
        if ($idDept !== null) {
            $sql .= ($sql === '' ? ' WHERE' : ' AND') . ' v.id_dept = ?';
            $params[] = $idDept;
        }
        return $sql;
    }

    /** Satu pegawai (untuk form ubah). */
    public static function ambil(int $id): ?array
    {
        return Database::satu(
            'SELECT id_pegawai, nama, jabatan, gaji, id_dept, id_atasan FROM pegawai WHERE id_pegawai = ?',
            [$id]
        );
    }

    /** Pilihan atasan / anggota tim: semua pegawai. */
    public static function pilihan(): array
    {
        return Database::semua('SELECT id_pegawai, nama, jabatan FROM pegawai ORDER BY nama');
    }

    public static function simpan(string $nama, string $jabatan, float $gaji, int $idDept, ?int $idAtasan, ?int $id = null): void
    {
        if ($id === null) {
            // DDL latihan memakai PRIMARY KEY tanpa AUTO_INCREMENT: id baru = MAX + 1.
            $idBaru = (int)(Database::satu('SELECT COALESCE(MAX(id_pegawai), 100) + 1 AS id FROM pegawai')['id'] ?? 101);
            Database::query(
                'INSERT INTO pegawai (id_pegawai, nama, jabatan, gaji, id_dept, id_atasan) VALUES (?, ?, ?, ?, ?, ?)',
                [$idBaru, $nama, $jabatan, $gaji, $idDept, $idAtasan]
            );
            return;
        }
        Database::query(
            'UPDATE pegawai SET nama = ?, jabatan = ?, gaji = ?, id_dept = ?, id_atasan = ? WHERE id_pegawai = ?',
            [$nama, $jabatan, $gaji, $idDept, $idAtasan, $id]
        );
    }

    public static function hapus(int $id): void
    {
        Database::query('DELETE FROM pegawai WHERE id_pegawai = ?', [$id]);
    }

    /** Validasi aturan bisnis: pegawai dengan bawahan tidak boleh dihapus. */
    public static function jumlahBawahan(int $id): int
    {
        $r = Database::satu('SELECT COUNT(*) AS jml FROM pegawai WHERE id_atasan = ?', [$id]);
        return (int)($r['jml'] ?? 0);
    }

    /** Validasi aturan bisnis: pegawai dengan penugasan proyek tidak boleh dihapus. */
    public static function jumlahPenugasan(int $id): int
    {
        $r = Database::satu('SELECT COUNT(*) AS jml FROM penugasan WHERE id_pegawai = ?', [$id]);
        return (int)($r['jml'] ?? 0);
    }
}
