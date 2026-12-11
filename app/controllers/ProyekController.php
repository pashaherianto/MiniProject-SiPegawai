<?php
// [B] Controller Proyek: daftar + tim/jam (5d), multi-proyek (5i), CRUD proyek & penugasan.
$perHalaman = 10;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];

    if ($aksi === 'simpan') {
        $nama     = trim((string)($_POST['nama_proyek'] ?? ''));
        $idDept   = (int)($_POST['id_dept'] ?? 0);
        $anggaran = (float)($_POST['anggaran'] ?? 0);
        $id       = ($_POST['id_proyek'] ?? '') !== '' ? (int)$_POST['id_proyek'] : null;
        if ($nama === '' || $idDept <= 0 || $anggaran < 0) {
            flash('danger', 'Validasi gagal: nama proyek, departemen, dan anggaran (>= 0) wajib benar.');
        } elseif (!Database::satu('SELECT id_dept FROM departemen WHERE id_dept = ?', [$idDept])) {
            flash('danger', 'Validasi gagal: departemen tidak ditemukan.');
        } else {
            try {
                ProyekModel::simpan($nama, $idDept, $anggaran, $id);
                flash('success', $id === null ? "Proyek {$nama} berhasil ditambahkan." : "Proyek {$nama} berhasil diubah.");
            } catch (PDOException $e) {
                flash('danger', 'Gagal menyimpan proyek: ' . $e->getMessage());
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = (int)($_POST['id_proyek'] ?? 0);
        $pr = ProyekModel::ambil($id);
        // Penanganan FK ramah: proyek dengan penugasan tidak boleh dihapus.
        if (!$pr) {
            flash('warning', 'Proyek tidak ditemukan.');
        } elseif (($jml = ProyekModel::jumlahPenugasan($id)) > 0) {
            flash('danger', "Proyek {$pr['nama_proyek']} tidak dapat dihapus karena masih memiliki {$jml} penugasan tim.");
        } else {
            try {
                ProyekModel::hapus($id);
                flash('success', "Proyek {$pr['nama_proyek']} berhasil dihapus.");
            } catch (PDOException $e) {
                flash('danger', "Proyek {$pr['nama_proyek']} tidak dapat dihapus karena masih dipakai data lain.");
            }
        }
    } elseif ($aksi === 'tugaskan') {
        $idPegawai = (int)($_POST['id_pegawai'] ?? 0);
        $idProyek  = (int)($_POST['id_proyek'] ?? 0);
        $jam       = (int)($_POST['jam_kerja'] ?? 0);
        if ($idPegawai <= 0 || $idProyek <= 0 || $jam <= 0) {
            flash('danger', 'Validasi gagal: pegawai, proyek, dan jam kerja (> 0) wajib diisi.');
        } elseif (PenugasanModel::ada($idPegawai, $idProyek)) {
            flash('warning', 'Pegawai tersebut sudah ditugaskan pada proyek ini. Gunakan ubah jam kerja.');
        } else {
            PenugasanModel::tambah($idPegawai, $idProyek, $jam);
            flash('success', 'Penugasan berhasil ditambahkan.');
        }
    } elseif ($aksi === 'ubah_jam') {
        $idPegawai = (int)($_POST['id_pegawai'] ?? 0);
        $idProyek  = (int)($_POST['id_proyek'] ?? 0);
        $jam       = (int)($_POST['jam_kerja'] ?? 0);
        if ($jam <= 0) {
            flash('danger', 'Validasi gagal: jam kerja harus lebih dari 0.');
        } else {
            PenugasanModel::ubahJam($idPegawai, $idProyek, $jam);
            flash('success', 'Jam kerja penugasan berhasil diubah.');
        }
    } elseif ($aksi === 'lepas') {
        PenugasanModel::hapus((int)($_POST['id_pegawai'] ?? 0), (int)($_POST['id_proyek'] ?? 0));
        flash('success', 'Penugasan berhasil dihapus.');
    }
    redirect('proyek', ['cari' => $_POST['cari'] ?? '', 'hal' => $_POST['hal'] ?? 1]);
}

// --- GET ---
$cari   = cari_saat();
$hal    = halaman_saat();
$total  = ProyekModel::hitung($cari);
$offset = ($hal - 1) * $perHalaman;
$proyek = ProyekModel::daftar($cari, $perHalaman, $offset);
$rekap  = ProyekModel::rekapTim();     // 5d (bentuk soal: INNER JOIN + ORDER total_jam)
$multi  = ProyekModel::multiProyek();  // 5i
$dept   = DepartemenModel::semua();
$pilihanPegawai = PegawaiModel::pilihan();
$detailId = (int)($_GET['detail'] ?? 0);
$detailProyek = $detailId > 0 ? ProyekModel::ambil($detailId) : null;
$tim = $detailProyek ? ProyekModel::tim($detailId) : [];

require BASE_PATH . '/app/views/proyek/index.php';
