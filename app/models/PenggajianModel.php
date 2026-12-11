<?php
// [A] Model penggajian: penyesuaian massal 5e (UPDATE+JOIN dalam transaksi) & anomali 5j.
class PenggajianModel
{
    /**
     * Pratinjau Soal 5e: gaji lama, gaji baru, selisih per pegawai satu departemen
     * (belum mengubah data — pratinjau sebelum konfirmasi, sesuai alur Gambar 32).
     */
    public static function pratinjau(int $idDept, float $persen): array
    {
        return Database::semua(
            "/* Soal 5e (pratinjau): pegawai satu departemen + simulasi gaji baru */
             SELECT p.id_pegawai, p.nama, p.jabatan, p.gaji,
                    ROUND(p.gaji * (1 + ? / 100)) AS gaji_baru,
                    ROUND(p.gaji * ? / 100)       AS selisih
             FROM pegawai p
             INNER JOIN departemen d ON d.id_dept = p.id_dept
             WHERE d.id_dept = ?
             ORDER BY p.id_pegawai",
            [$persen, $persen, $idDept]
        );
    }

    /**
     * Soal 5e (proses): satu perintah UPDATE dengan JOIN ke tabel departemen.
     * Dijalankan dalam satu transaksi; mengembalikan jumlah baris terubah
     * (affected rows) untuk ditampilkan ke pengguna.
     */
    public static function naikkanGaji(int $idDept, float $persen): int
    {
        $pdo = Database::conn();
        $pdo->beginTransaction();
        try {
            $stmt = Database::query(
                "/* Soal 5e: UPDATE dengan JOIN — kenaikan gaji massal satu departemen */
                 UPDATE pegawai p
                 INNER JOIN departemen d ON d.id_dept = p.id_dept
                 SET p.gaji = ROUND(p.gaji * (1 + :persen / 100))
                 WHERE d.id_dept = :id_dept",
                [':persen' => $persen, ':id_dept' => $idDept]
            );
            $terubah = $stmt->rowCount();
            $pdo->commit();
            return $terubah;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Soal 5j: anomali — gaji pegawai lebih besar daripada gaji atasan langsung. */
    public static function anomaliGaji(): array
    {
        return Database::semua(
            "/* Soal 5j: pegawai dengan gaji > gaji atasan (self join + perbandingan kolom) */
             SELECT p.nama AS pegawai, p.jabatan, p.gaji AS gaji_pegawai,
                    a.nama AS atasan, a.gaji AS gaji_atasan,
                    p.gaji - a.gaji AS selisih
             FROM pegawai p
             INNER JOIN pegawai a ON a.id_pegawai = p.id_atasan
             WHERE p.gaji > a.gaji
             ORDER BY selisih DESC"
        );
    }

    /** Departemen untuk dropdown form penyesuaian. */
    public static function pilihanDepartemen(): array
    {
        return Database::semua(
            'SELECT d.id_dept, d.nama_dept, COUNT(p.id_pegawai) AS jumlah_pegawai
             FROM departemen d
             LEFT JOIN pegawai p ON p.id_dept = d.id_dept
             GROUP BY d.id_dept, d.nama_dept
             ORDER BY d.nama_dept'
        );
    }
}
