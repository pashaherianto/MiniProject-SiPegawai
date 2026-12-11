<?php
// [A] Model penugasan (tabel penghubung pegawai–proyek) + CRUD.
class PenugasanModel
{
    /** Cek duplikat kunci komposit sebelum INSERT. */
    public static function ada(int $idPegawai, int $idProyek): bool
    {
        $r = Database::satu(
            'SELECT COUNT(*) AS jml FROM penugasan WHERE id_pegawai = ? AND id_proyek = ?',
            [$idPegawai, $idProyek]
        );
        return (int)($r['jml'] ?? 0) > 0;
    }

    public static function tambah(int $idPegawai, int $idProyek, int $jamKerja): void
    {
        Database::query(
            'INSERT INTO penugasan (id_pegawai, id_proyek, jam_kerja) VALUES (?, ?, ?)',
            [$idPegawai, $idProyek, $jamKerja]
        );
    }

    public static function ubahJam(int $idPegawai, int $idProyek, int $jamKerja): void
    {
        Database::query(
            'UPDATE penugasan SET jam_kerja = ? WHERE id_pegawai = ? AND id_proyek = ?',
            [$jamKerja, $idPegawai, $idProyek]
        );
    }

    public static function hapus(int $idPegawai, int $idProyek): void
    {
        Database::query(
            'DELETE FROM penugasan WHERE id_pegawai = ? AND id_proyek = ?',
            [$idPegawai, $idProyek]
        );
    }
}
