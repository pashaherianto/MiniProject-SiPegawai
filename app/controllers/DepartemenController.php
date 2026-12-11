<?php
// [B] Controller Departemen: statistik gaji (5b), tanpa pegawai (5c), proyek & anggaran (5h), CRUD.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $aksi  = $_POST['aksi'];

    if ($aksi === 'simpan') {
        $nama   = trim((string)($_POST['nama_dept'] ?? ''));
        $lokasi = trim((string)($_POST['lokasi'] ?? ''));
        $id     = ($_POST['id_dept'] ?? '') !== '' ? (int)$_POST['id_dept'] : null;
        if ($nama === '' || $lokasi === '') {
            flash('danger', 'Validasi gagal: nama dan lokasi departemen wajib diisi.');
        } else {
            try {
                DepartemenModel::simpan($nama, $lokasi, $id);
                flash('success', $id === null ? "Departemen {$nama} berhasil ditambahkan." : "Departemen {$nama} berhasil diubah.");
            } catch (PDOException $e) {
                flash('danger', 'Gagal menyimpan departemen: ' . $e->getMessage());
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = (int)($_POST['id_dept'] ?? 0);
        $d  = DepartemenModel::ambil($id);
        // Penanganan FK ramah: departemen dipakai pegawai/proyek tidak boleh dihapus.
        if (!$d) {
            flash('warning', 'Departemen tidak ditemukan.');
        } elseif (($jml = DepartemenModel::jumlahPegawai($id)) > 0) {
            flash('danger', "Departemen {$d['nama_dept']} tidak dapat dihapus karena masih memiliki {$jml} pegawai.");
        } elseif (($jml = DepartemenModel::jumlahProyek($id)) > 0) {
            flash('danger', "Departemen {$d['nama_dept']} tidak dapat dihapus karena masih menangani {$jml} proyek.");
        } else {
            try {
                DepartemenModel::hapus($id);
                flash('success', "Departemen {$d['nama_dept']} berhasil dihapus.");
            } catch (PDOException $e) {
                flash('danger', "Departemen {$d['nama_dept']} tidak dapat dihapus karena masih dipakai data lain.");
            }
        }
    }
    redirect('departemen');
}

// --- GET ---
$statistik = DepartemenModel::statistikGaji();   // 5b
$ringkasan = DepartemenModel::ringkasanProyek(); // 5h + penanda 5c
$tanpaPegawai = DepartemenModel::tanpaPegawai(); // 5c

require BASE_PATH . '/app/views/departemen/index.php';
