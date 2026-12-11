<?php
// [B] Controller Data Pegawai: daftar (5a, 5g) + CRUD + validasi aturan bisnis.
$perHalaman = 10;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];

    if ($aksi === 'simpan') {
        $nama     = trim((string)($_POST['nama'] ?? ''));
        $jabatan  = trim((string)($_POST['jabatan'] ?? ''));
        $gaji     = (float)($_POST['gaji'] ?? 0);
        $idDept   = (int)($_POST['id_dept'] ?? 0);
        $idAtasan = ($_POST['id_atasan'] ?? '') !== '' ? (int)$_POST['id_atasan'] : null;
        $id       = ($_POST['id_pegawai'] ?? '') !== '' ? (int)$_POST['id_pegawai'] : null;

        // Validasi sisi server (wajib).
        if ($nama === '' || $jabatan === '' || $gaji <= 0 || $idDept <= 0) {
            flash('danger', 'Validasi gagal: nama, jabatan, gaji (> 0), dan departemen wajib diisi.');
        } elseif ($idAtasan !== null && !Database::satu('SELECT id_pegawai FROM pegawai WHERE id_pegawai = ?', [$idAtasan])) {
            flash('danger', 'Validasi gagal: atasan harus pegawai yang sudah ada.');
        } elseif ($idAtasan !== null && $idAtasan === $id) {
            flash('danger', 'Validasi gagal: pegawai tidak boleh menjadi atasan dirinya sendiri.');
        } elseif ($idDept > 0 && !Database::satu('SELECT id_dept FROM departemen WHERE id_dept = ?', [$idDept])) {
            flash('danger', 'Validasi gagal: departemen tidak ditemukan.');
        } else {
            try {
                PegawaiModel::simpan($nama, $jabatan, $gaji, $idDept, $idAtasan, $id);
                flash('success', $id === null ? "Pegawai {$nama} berhasil ditambahkan." : "Data pegawai {$nama} berhasil diubah.");
            } catch (PDOException $e) {
                flash('danger', 'Gagal menyimpan pegawai: ' . $e->getMessage());
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = (int)($_POST['id_pegawai'] ?? 0);
        $p  = PegawaiModel::ambil($id);
        // Aturan bisnis: pegawai yang masih memiliki bawahan atau penugasan tidak boleh dihapus.
        if (!$p) {
            flash('warning', 'Pegawai tidak ditemukan.');
        } elseif (($jml = PegawaiModel::jumlahBawahan($id)) > 0) {
            flash('danger', "Pegawai {$p['nama']} tidak dapat dihapus karena masih memiliki {$jml} bawahan langsung.");
        } elseif (($jml = PegawaiModel::jumlahPenugasan($id)) > 0) {
            flash('danger', "Pegawai {$p['nama']} tidak dapat dihapus karena masih memiliki penugasan pada {$jml} proyek.");
        } else {
            try {
                PegawaiModel::hapus($id);
                flash('success', "Pegawai {$p['nama']} berhasil dihapus.");
            } catch (PDOException $e) {
                // Pelanggaran foreign key ditangani dengan pesan yang ramah.
                flash('danger', "Pegawai {$p['nama']} tidak dapat dihapus karena masih dipakai data lain.");
            }
        }
    }
    redirect('pegawai', ['hal' => $_POST['hal'] ?? 1, 'cari' => $_POST['cari'] ?? '']);
}

// --- GET: daftar pegawai ---
$cari    = cari_saat();
$hal     = halaman_saat();
$idDept  = ($_GET['id_dept'] ?? '') !== '' ? (int)$_GET['id_dept'] : null;
$total   = PegawaiModel::hitung($cari, $idDept);
$offset  = ($hal - 1) * $perHalaman;
$pegawai = PegawaiModel::daftar($cari, $idDept, $perHalaman, $offset);
$dept    = DepartemenModel::semua();
$pilihan = PegawaiModel::pilihan();

require BASE_PATH . '/app/views/pegawai/list.php';
