<?php
// [B] View Penggajian: penyesuaian massal 5e (wireframe 5.2) + anomali gaji 5j.
$totalSelisih = array_sum(array_column($pratinjau, 'selisih'));
?>
<div class="row g-3">
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Penyesuaian Gaji Massal <span class="badge text-bg-light border">Soal 5e</span></h2>
        <p class="text-muted small">Pilih departemen &amp; persentase, tampilkan pratinjau, lalu konfirmasi. Proses dijalankan dalam satu transaksi.</p>
        <form method="get" action="<?= BASE_URL ?>/index.php" class="row g-2">
          <input type="hidden" name="page" value="penggajian">
          <div class="col-12">
            <label class="form-label">Departemen</label>
            <select class="form-select" name="id_dept" required>
              <option value="">— pilih departemen —</option>
              <?php foreach ($deptList as $d): ?>
                <option value="<?= (int)$d['id_dept'] ?>" <?= $idDept === (int)$d['id_dept'] ? 'selected' : '' ?>>
                  <?= e($d['nama_dept']) ?> (<?= (int)$d['jumlah_pegawai'] ?> pegawai)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-7">
            <label class="form-label">Penyesuaian (%)</label>
            <input class="form-control" type="number" step="0.5" name="persen" value="<?= e($persen ?? '10') ?>" required>
          </div>
          <div class="col-5">
            <label class="form-label">&nbsp;</label>
            <button class="btn btn-outline-primary w-100" type="submit">Pratinjau</button>
          </div>
        </form>

        <?php if ($persen !== null && $idDept > 0): ?>
          <?php if (!$deptPilih): ?>
            <div class="alert alert-danger mt-3 mb-0">Departemen tidak ditemukan.</div>
          <?php elseif (empty($pratinjau)): ?>
            <div class="alert alert-warning mt-3 mb-0">Departemen <strong><?= e($deptPilih['nama_dept']) ?></strong> belum memiliki pegawai, tidak ada yang perlu disesuaikan.</div>
          <?php else: ?>
            <div class="alert alert-info mt-3 mb-0 small">
              Pratinjau untuk <strong><?= (int)count($pratinjau) ?></strong> pegawai departemen
              <strong><?= e($deptPilih['nama_dept']) ?></strong> dengan penyesuaian <strong><?= e($persen) ?>%</strong>.
              Klik <em>Proses Kenaikan</em> untuk menjalankan UPDATE dalam satu transaksi.
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Pratinjau Perubahan
          <span class="text-muted small">(<?= count($pratinjau) ?> pegawai)</span>
          <span class="badge text-bg-light border">Soal 5e</span>
        </h2>
        <?php if (empty($pratinjau)): ?>
          <div class="alert alert-secondary mb-0">Belum ada pratinjau. Pilih departemen dan persentase lalu klik <em>Pratinjau</em>.</div>
        <?php else: ?>
          <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead class="table-light"><tr>
              <th>Nama</th><th>Jabatan</th><th class="text-end">Gaji Lama</th>
              <th class="text-end">Gaji Baru</th><th class="text-end">Selisih</th>
            </tr></thead>
            <tbody>
            <?php foreach ($pratinjau as $pj): ?>
              <tr>
                <td class="fw-semibold"><?= e($pj['nama']) ?></td>
                <td><?= e($pj['jabatan']) ?></td>
                <td class="text-end"><?= format_rupiah($pj['gaji']) ?></td>
                <td class="text-end"><?= format_rupiah($pj['gaji_baru']) ?></td>
                <td class="text-end <?= (float)$pj['selisih'] >= 0 ? 'text-success' : 'text-danger' ?>">
                  <?= (float)$pj['selisih'] >= 0 ? '+' : '−' . '' ?><?= format_rupiah(abs((float)$pj['selisih'])) ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr><td colspan="4" class="fw-semibold">Total perubahan beban gaji</td>
                  <td class="text-end fw-semibold"><?= format_rupiah($totalSelisih) ?></td></tr>
            </tfoot>
          </table>
          </div>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiGaji">Proses Kenaikan</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-body">
    <h2 class="h6">Anomali Gaji — Pegawai dengan Gaji di Atasan-nya <span class="badge text-bg-light border">Soal 5j</span></h2>
    <p class="text-muted small">Self join pegawai + perbandingan kolom gaji.</p>
    <div class="table-responsive">
    <table class="table table-sm table-hover align-middle mb-0">
      <thead class="table-light"><tr>
        <th>Pegawai</th><th>Jabatan</th><th class="text-end">Gaji Pegawai</th>
        <th>Atasan</th><th class="text-end">Gaji Atasan</th><th class="text-end">Selisih</th>
      </tr></thead>
      <tbody>
      <?php if (empty($anomali)): ?>
        <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada anomali: seluruh pegawai memiliki gaji tidak lebih besar dari atasannya.</td></tr>
      <?php endif; ?>
      <?php foreach ($anomali as $a): ?>
        <tr class="baris-anomali">
          <td class="fw-semibold"><?= e($a['pegawai']) ?></td>
          <td><?= e($a['jabatan']) ?></td>
          <td class="text-end"><?= format_rupiah($a['gaji_pegawai']) ?></td>
          <td><?= e($a['atasan']) ?></td>
          <td class="text-end"><?= format_rupiah($a['gaji_atasan']) ?></td>
          <td class="text-end fw-semibold text-danger">+<?= format_rupiah($a['selisih']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<!-- Modal konfirmasi penyesuaian gaji (sesuai wireframe 5.2) -->
<div class="modal fade" id="modalKonfirmasiGaji" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="<?= e(url('penggajian')) ?>">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Penyesuaian Gaji</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="aksi" value="proses">
        <input type="hidden" name="id_dept" value="<?= (int)$idDept ?>">
        <input type="hidden" name="persen" value="<?= e($persen ?? '') ?>">
        <p>Gaji <strong><?= count($pratinjau) ?> pegawai</strong> di departemen
           <strong><?= e($deptPilih['nama_dept'] ?? '') ?></strong> akan disesuaikan
           <strong><?= e($persen ?? '') ?>%</strong>.</p>
        <p class="text-muted small mb-0">Proses dijalankan dalam satu transaksi dan tidak dapat dibatalkan otomatis.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Ya, Proses</button>
      </div>
    </form>
  </div></div>
</div>
