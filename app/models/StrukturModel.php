<?php
// [A] Model struktur organisasi: bagan dari relasi rekursif id_atasan (5a) + rentang kendali (5f).
class StrukturModel
{
    /** Data datar seluruh pegawai; bagan dibangun di sisi aplikasi (rekursi di kode, sesuai ketentuan). */
    public static function semuaPegawai(): array
    {
        return Database::semua(
            "/* Soal 5a: nama atasan via LEFT self join (COALESCE dipakai di view bagan) */
             SELECT p.id_pegawai, p.nama, p.jabatan, p.gaji, p.id_dept, p.id_atasan,
                    COALESCE(a.nama, '-') AS atasan,
                    d.nama_dept
             FROM pegawai p
             LEFT JOIN pegawai a    ON a.id_pegawai = p.id_atasan
             LEFT JOIN departemen d ON d.id_dept = p.id_dept
             ORDER BY p.id_pegawai"
        );
    }

    /** Susun pohon atasan–bawahan di PHP dari hasil query tanpa subquery. */
    public static function bagan(): array
    {
        $pegawai = self::semuaPegawai();
        $peta = [];
        foreach ($pegawai as $p) {
            $p['bawahan'] = [];
            $peta[(int)$p['id_pegawai']] = $p;
        }
        $akar = [];
        foreach ($peta as $id => $p) {
            $idAtasan = $p['id_atasan'];
            if ($idAtasan === null || !isset($peta[(int)$idAtasan])) {
                $akar[] = &$peta[$id];
            } else {
                $peta[(int)$idAtasan]['bawahan'][] = &$peta[$id];
            }
        }
        unset($p);
        return $akar;
    }

    /** Soal 5f: atasan dengan minimal 3 bawahan langsung (self join + HAVING). */
    public static function rentangKendali(): array
    {
        return Database::semua(
            "/* Soal 5f: atasan dengan >= 3 bawahan langsung */
             SELECT a.nama, a.jabatan,
                    COUNT(p.id_pegawai) AS jumlah_bawahan
             FROM pegawai a
             INNER JOIN pegawai p ON p.id_atasan = a.id_pegawai
             GROUP BY a.id_pegawai, a.nama, a.jabatan
             HAVING COUNT(p.id_pegawai) >= 3
             ORDER BY jumlah_bawahan DESC"
        );
    }
}
