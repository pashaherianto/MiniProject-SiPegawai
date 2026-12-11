# SiPegawai — Mini Proyek Basis Data Lanjut

Aplikasi web kepegawaian sederhana: struktur organisasi, data pegawai, departemen, proyek,
dan penggajian. Dibangun untuk mewujudkan Soal 5a–5j Kasus 5 (db_kepegawaian) pada modul
Mini Proyek Basis Data Lanjut (Ganjil 2026/2027) sebagai aplikasi web tiga lapis
(Peramban → PHP → MySQL/MariaDB).

## Prasyarat

- PHP ≥ 8.0 dengan ekstensi `pdo_mysql`
- MySQL ≥ 8.0 **atau** MariaDB ≥ 10.4 (XAMPP sudah termasuk keduanya)
- Browser modern

## Cara Menjalankan

1. **Salin konfigurasi**

   ```bash
   cp config/config.example.php config/config.php
   ```

   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, dan `BASE_URL`
   (contoh XAMPP standar: `http://localhost/sipegawai/public`).

2. **Buat basis data + data awal** (skrip dapat dijalankan berulang):

   ```bash
   php database/reset.php
   ```

   Perintah ini menjalankan `database/01_schema_dan_data.sql` (tabel inti + data awal
   dari dokumen latihan, tanpa perubahan struktur) dan `database/02_tambahan.sql`
   (view `v_pegawai_dept`).

3. **Jalankan aplikasi** — pilih salah satu:

   - **XAMPP**: letakkan folder proyek di `htdocs/sipegawai`, nyalakan Apache + MySQL,
     buka `http://localhost/sipegawai/public/index.php?page=beranda`
   - **Server bawaan PHP**:

     ```bash
     php -S 127.0.0.1:8080 -t public
     # buka http://127.0.0.1:8080/index.php?page=beranda
     ```

## Pemetaan Soal → Halaman

| Soal | Fitur | Halaman |
|------|-------|---------|
| 5a | Kolom "atasan" (LEFT self join, IFNULL/COALESCE) | Pegawai, Struktur Organisasi |
| 5b | Rata-rata / maksimum / minimum gaji per departemen (HAVING) | Departemen |
| 5c | Penanda departemen "tanpa pegawai" (LEFT JOIN + IS NULL) | Departemen |
| 5d | Jumlah tim & total jam kerja per proyek (COUNT, SUM) | Proyek |
| 5e | Penyesuaian gaji massal (UPDATE ... JOIN) + view `v_pegawai_dept` | Penggajian |
| 5f | Atasan dengan minimal 3 bawahan (self join + HAVING) | Struktur Organisasi |
| 5g | Penanda pegawai "tidak ada proyek" (LEFT JOIN) | Pegawai |
| 5h | Jumlah proyek & anggaran per departemen, termasuk 0 (LEFT JOIN, IFNULL) | Departemen |
| 5i | Pegawai yang terlibat lebih dari 2 proyek (HAVING) | Proyek |
| 5j | Anomali gaji pegawai > atasannya (self join) | Penggajian, Pegawai |

Seluruh query soal ditulis sebagai raw SQL eksplisit di `app/models/` dengan komentar
kode soal (`/* Soal 5x */`), **tanpa subquery**, seluruh input melalui prepared statement,
dan penyesuaian gaji 5e dijalankan dalam satu transaksi.

## Aturan Demo (penting)

Hasil Soal 5f–5j pada dokumen latihan **dihitung setelah kenaikan gaji 10% departemen
Teknologi Informasi (Soal 5e) dijalankan sekali** dari data awal. Urutan demo:

1. `php database/reset.php` (kembali ke data awal — gaji pra-kenaikan)
2. Jalankan fitur **Penggajian → Penyesuaian Gaji Massal** untuk departemen Teknologi
   Informasi, kenaikan 10%, tepat **satu kali**
3. Tunjukkan halaman-halaman bertanda 5f–5j

## Struktur Proyek

```
sipegawai/
├── database/
│   ├── 01_schema_dan_data.sql   # tabel inti + data awal (dokumen latihan)
│   ├── 02_tambahan.sql          # view v_pegawai_dept
│   └── reset.php                # reset DB ke data awal
├── app/
│   ├── controllers/             # logika halaman (router: ?page=<nama>)
│   ├── models/                  # seluruh query SQL (berkomentar kode soal)
│   └── views/                   # templat halaman (layout + 6 halaman)
├── public/                      # front controller, css
├── config/                      # config.example.php (config.php tidak di-commit)
└── docs/                        # laporan PDF + tangkapan layar + skrip demo
```

## Fitur Umum yang Diterapkan

- Tata letak konsisten: navbar atas, sidebar, area konten
- CRUD semua tabel master dengan validasi sisi server
- Notifikasi sukses/gagal (flash) dan konfirmasi sebelum hapus (modal)
- Pelanggaran foreign key ditangani dengan pesan ramah
  (contoh: *"Departemen X tidak dapat dihapus karena masih memiliki N pegawai"*)
- Format Indonesia: tanggal `13 Nov 2026`, uang `Rp7.650.000`
- Pencarian pada halaman daftar; paginasi untuk tabel lebih dari 10 baris
- Grafik Chart.js pada dasbor (beban gaji per departemen)
- `TANGGAL_ACUAN` = `2026-11-13` pada mode demo (konfigurasi)
