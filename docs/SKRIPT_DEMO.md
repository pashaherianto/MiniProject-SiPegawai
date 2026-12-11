# Skrip Video Demo SiPegawai (5–10 menit)

Rekam layar mengikuti urutan di bawah. Sebelum merekam, pastikan kondisi data awal:
`php database/reset.php` — gaji masih pra-kenaikan (Hartono 25.000.000, dst).
Aplikasi berjalan di `http://localhost/sipegawai/public/index.php?page=beranda`
(atau `http://127.0.0.1:8080/index.php?page=beranda` bila memakai server bawaan PHP).

| Menit | Aksi | Tutup soal |
|-------|------|-----------|
| 0:00 | Buka beranda. Jelaskan arsitektur tiga lapis + 4 kartu ringkasan + grafik beban gaji per departemen. | — |
| 0:45 | Buka **Struktur Organisasi**. Jelaskan relasi rekursif `id_atasan`, bagan dari query tanpa subquery (rekursi di kode), lalu tabel Rentang Kendali. | 5a, 5f |
| 1:45 | Buka **Departemen**. Tunjukkan statistik gaji (HAVING rata-rata > 8jt), penanda Legal "tanpa pegawai", dan jumlah proyek & anggaran termasuk 0. | 5b, 5c, 5h |
| 2:45 | Buka **Proyek**. Tunjukkan jumlah tim + total jam, rekap urut jam terbesar, dan kotak Pegawai Multi-Proyek. | 5d, 5i |
| 3:45 | Klik **Tim** pada proyek Sistem ERP: tambah penugasan (pilih pegawai + jam), ubah jam, lepas penugasan. Coba juga tugaskan pegawai yang sudah ada → tunjukkan pesan penolakan duplikat. | CRUD penugasan |
| 5:00 | Buka **Pegawai**. Jelaskan kolom Atasan (5a), badge oranye "tanpa proyek" (5g), pencarian + filter departemen, paginasi. Tambah pegawai baru lewat modal → notifikasi sukses → hapus pegawai baru itu. Lalu coba hapus Wulan → pesan ramah "masih memiliki 3 bawahan". | CRUD + FK ramah |
| 6:30 | Buka **Penggajian**. Pilih Teknologi Informasi, kenaikan 10%, klik **Pratinjau** (gaji lama → baru, total +7.350.000). Klik **Proses Kenaikan** → konfirmasi → notifikasi "UPDATE mengubah 5 baris". Tekankan: satu perintah UPDATE+JOIN dalam satu transaksi. | 5e |
| 7:45 | Masih di Penggajian: tunjukkan tabel **Anomali Gaji** — Doni 17.600.000 > Wulan 16.500.000 (+1.100.000). | 5j |
| 8:15 | Kembali ke **Struktur** dan **Pegawai**: tunjukkan gaji baru di bagan (Hartono 27.500.000) dan baris merah Doni (5j). Jelaskan bahwa 5f–5j dihitung setelah 5e dijalankan sekali, sesuai ketentuan modul. | 5f–5j |
| 9:00 | Tutup: kode di `app/models/` berkomentar kode soal, prepared statement di mana-mana, README untuk menjalankan dari nol. | — |

Tips: layar 1400×900+, perbesar teks browser (Cmd/Ctrl +) agar tabel terbaca jelas.
Jangan menjalankan 5e dua kali sebelum merekam — reset lagi bila perlu.
