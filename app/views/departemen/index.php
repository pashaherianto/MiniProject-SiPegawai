<?php
// [B] View Departemen: statistik gaji (5b), tanpa pegawai (5c), proyek & anggaran (5h), CRUD.
?>
<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Statistik Gaji per Departemen <span class="badge text-bg-light border">Soal 5b</span></h2>
        <p class="text-muted small">Rata-rata, maksimum, minimum gaji — hanya departemen dengan rata-rata di atas Rp8.000.000 (HAVING).</p>
        <table class="table table-sm align-middle mb-0">
          <thead class="table-light"><tr>
            <th>Departemen</th><th class="text-center">Pegawai</th>
            <th class="text-end">Rata-rata</th><th class="text-end">Maksimum</th><th class="text-end">Minimum</th>
          </tr></thead>
          <tbody>
          <?php if (empty($statistik)): ?>
            <tr><td colspan="5" class="text-muted text-center">Tidak ada departemen dengan rata-rata gaji di atas Rp8.000.000.</td></tr>
          <?php endif; ?>
          <?php foreach ($statistik as $s): ?>
            <tr>
              <td class="fw-semibold"><?= e($s['nama_dept']) ?></td>
              <td class="text-center"><?= (int)$s['jumlah_pegawai'] ?></td>
              <td class="text-end"><?= format_rupiah($s['rata_gaji']) ?></td>
              <td class="text-end"><?= format_rupiah($s['gaji_maks']) ?></td>
              <td class="text-end"><?= format_rupiah($s['gaji_min']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Departemen Tanpa Pegawai <span class="badge text-bg-light border">Soal 5c</span></h2>
        <p class="text-muted small">Penanda LEFT JOIN + IS NULL.</p>
        <?php if (empty($tanpaPegawai)): ?>
          <div class="alert alert-success mb-0">Semua departemen sudah memiliki pegawai.</div>
        <?php else: ?>
          <ul class="list-group">
            <?php foreach ($tanpaPegawai as $t): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><?= e($t['nama_dept']) ?></span>
                <span class="small text-muted"><?= e($t['lokasi']) ?></span>
                <span class="badge text-bg-warning">tanpa pegawai</span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="h6 mb-0">Semua Departemen — Proyek &amp; Anggaran <span class="badge text-bg-light border">Soal 5h</span></h2>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDepartemen"
              onclick="siapkanFormDepartemen()">+ Tambah Departemen</button>
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr>
        <th>Departemen</th><th>Lokasi</th><th class="text-center">Pegawai</th>
        <th class="text-center">Proyek</th><th class="text-end">Total Anggaran</th><th class="text-end">Aksi</th>
      </tr></thead>
      <tbody>
      <?php foreach ($ringkasan as $r): ?>
        <tr>
          <td class="fw-semibold">
            <?= e($r['nama_dept']) ?>
            <?php if ((int)$r['jumlah_pegawai'] === 0): ?><span class="badge text-bg-warning">tanpa pegawai</span><?php endif; ?>
          </td>
          <td><?= e($r['lokasi']) ?></td>
          <td class="text-center"><?= (int)$r['jumlah_pegawai'] ?></td>
          <td class="text-center"><?= (int)$r['jumlah_proyek'] ?></td>
          <td class="text-end"><?= format_rupiah($r['total_anggaran']) ?></td>
          <td class="text-end text-nowrap">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalDepartemen"
              onclick='siapkanFormDepartemen(<?= json_encode([
                  'id_dept' => (int)$r['id_dept'], 'nama_dept' => $r['nama_dept'], 'lokasi' => $r['lokasi'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Ubah</button>
            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusDept"
              onclick='siapkanHapusDepartemen(<?= json_encode([
                  'id' => (int)$r['id_dept'], 'nama' => $r['nama_dept'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Hapus</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <p class="text-muted small mt-2 mb-0">Jumlah proyek &amp; anggaran memakai LEFT JOIN + COALESCE sehingga departemen tanpa proyek tetap tampil dengan nilai 0.</p>
  </div>
</div>

<!-- Modal tambah/ubah departemen -->
<div class="modal fade" id="modalDepartemen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="<?= e(url('departemen')) ?>">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalDept">Tambah Departemen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_dept" id="d_id_dept">
        <div class="mb-3">
          <label class="form-label">Nama Departemen</label>
          <input class="form-control" name="nama_dept" id="d_nama" required>
        </div>
        <div class="mb-1">
          <label class="form-label">Lokasi</label>
          <input class="form-control" name="lokasi" id="d_lokasi" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div></div>
</div>

<!-- Modal konfirmasi hapus -->
<div class="modal fade" id="modalHapusDept" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <form method="post" action="<?= e(url('departemen')) ?>">
      <div class="modal-body">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="id_dept" id="hd_id_dept">
        <p class="mb-0">Hapus departemen <strong id="hd_nama"></strong>? Departemen yang masih memiliki pegawai atau proyek tidak dapat dihapus.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
      </div>
    </form>
  </div></div>
</div>

<script>
function siapkanFormDepartemen(data) {
  document.getElementById('judulModalDept').textContent = data ? 'Ubah Departemen' : 'Tambah Departemen';
  document.getElementById('d_id_dept').value = data ? data.id_dept : '';
  document.getElementById('d_nama').value = data ? data.nama_dept : '';
  document.getElementById('d_lokasi').value = data ? data.lokasi : '';
}
function siapkanHapusDepartemen(data) {
  document.getElementById('hd_id_dept').value = data.id;
  document.getElementById('hd_nama').textContent = data.nama;
}
</script>
