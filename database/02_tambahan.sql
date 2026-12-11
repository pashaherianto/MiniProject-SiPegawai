-- [A] Objek tambahan: view v_pegawai_dept (Soal 5e) — dipakai halaman daftar pegawai.
-- Kolom id_pegawai/id_dept/id_atasan disertakan agar aplikasi bisa melakukan
-- self join atasan (5a) dan filter departemen di atas view.
USE db_kepegawaian;

CREATE OR REPLACE VIEW v_pegawai_dept AS
SELECT p.id_pegawai,
       p.nama,
       p.jabatan,
       p.gaji,
       p.id_dept,
       d.nama_dept,
       p.id_atasan
FROM pegawai p
INNER JOIN departemen d ON d.id_dept = p.id_dept;
