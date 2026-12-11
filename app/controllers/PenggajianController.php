<?php
// [B] Controller Penggajian: penyesuaian massal 5e (pratinjau → konfirmasi → transaksi) + anomali 5j.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'proses') {
    $idDept = (int)($_POST['id_dept'] ?? 0);
    $persen = (float)($_POST['persen'] ?? 0);
    $d = DepartemenModel::ambil($idDept);
    if (!$d) {
        flash('danger', 'Validasi gagal: departemen tidak ditemukan.');
    } elseif ($persen <= -100 || $persen === 0.0) {
        flash('danger', 'Validasi gagal: persentase penyesuaian tidak boleh 0 atau -100%.');
    } else {
        try {
            // Soal 5e: satu UPDATE + JOIN dijalankan dalam satu transaksi.
            $terubah = PenggajianModel::naikkanGaji($idDept, $persen);
            $arah = $persen > 0 ? 'kenaikan' : 'penurunan';
            flash('success', "Berhasil: UPDATE mengubah {$terubah} baris gaji {$arah} " . abs($persen)
                . "% di departemen {$d['nama_dept']}. Daftar pegawai dimuat ulang dari view v_pegawai_dept.");
        } catch (Throwable $e) {
            flash('danger', 'Penyesuaian gaji gagal dan dibatalkan (ROLLBACK): ' . $e->getMessage());
        }
    }
    redirect('penggajian');
}

// --- GET: form + pratinjau (jika departemen dipilih) + anomali 5j ---
$deptList  = PenggajianModel::pilihanDepartemen();
$anomali   = PenggajianModel::anomaliGaji(); // 5j
$idDept    = (int)($_GET['id_dept'] ?? 0);
$persen    = ($_GET['persen'] ?? '') !== '' ? (float)$_GET['persen'] : null;
$pratinjau = [];
$deptPilih = null;
if ($idDept > 0 && $persen !== null && $persen !== 0.0) {
    $deptPilih = DepartemenModel::ambil($idDept);
    if ($deptPilih) {
        $pratinjau = PenggajianModel::pratinjau($idDept, $persen);
    }
}

require BASE_PATH . '/app/views/penggajian/index.php';
