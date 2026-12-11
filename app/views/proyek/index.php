<?php
// [B] View Proyek: daftar + tim & jam (5d), multi-proyek (5i), kelola penugasan.
$paramPaginasi = $cari !== '' ? ['cari' => $cari] : [];
?>
<div class="d-flex flex-wrap gap-2 mb-3">
  <form class="d-flex gap-2 flex-grow-1" method="get" action="<?= BASE_URL ?>/index.php">
    <input type="hidden" name="page" value="proyek">
    <input class="form-control" type="search" name="cari" placeholder="Cari proyek/departemen..."
           value="<?= e($cari) ?>" style="max-width:280px">
    <button class="btn btn-outline-secondary" type="submit">Cari</button>
  </form>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProyek"
          onclick="siapkanFormProyek()">+ Tambah Proyek</button>
</div>

<div class="card mb-3"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead class="table-light">
    <tr><th>Proyek</th><th>Departemen</th><th class="text-end">Anggaran</th>
        <th class="text-center">Tim</th><th class="text-center">Total Jam</th><th class="text-end">Aksi</th></tr>
  </thead>
  <tbody>
  <?php if (empty($proyek)): ?>
    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada proyek yang cocok.</td></tr>
  <?php endif; ?>
  <?php foreach ($proyek as $pr): ?>
    <tr>
      <td class="fw-semibold"><?= e($pr['nama_proyek']) ?></td>
      <td><?= e($pr['nama_dept']) ?></td>
      <td class="text-end"><?= format_rupiah($pr['anggaran']) ?></td>
      <td class="text-center"><?= (int)$pr['jumlah_tim'] ?> orang</td>
      <td class="text-center"><?= (int)$pr['total_jam'] ?> jam</td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('proyek', ['detail' => (int)$pr['id_proyek'], 'cari' => $cari])) ?>">Tim</a>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalProyek"
          onclick='siapkanFormProyek(<?= json_encode([
              'id_proyek' => (int)$pr['id_proyek'], 'nama_proyek' => $pr['nama_proyek'],
              'id_dept' => (int)$pr['id_dept'] ?? 0, 'anggaran' => (float)$pr['anggaran'],
          ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Ubah</button>
        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusProyek"
          onclick='siapkanHapusProyek(<?= json_encode([
              'id' => (int)$pr['id_proyek'], 'nama' => $pr['nama_proyek'],
          ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Hapus</button>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div></div>
<?= render_paginasi($total, $perHalaman, 'proyek', $paramPaginasi) ?>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Rekap Tim &amp; Jam Kerja <span class="badge text-bg-light border">Soal 5d</span></h2>
        <p class="text-muted small">Jumlah anggota tim dan total jam per proyek, urut total jam terbesar (INNER JOIN seperti soal).</p>
        <table class="table table-sm align-middle mb-0">
          <thead class="table-light"><tr><th>Proyek</th><th class="text-center">Anggota</th><th class="text-end">Total Jam</th></tr></thead>
          <tbody>
          <?php foreach ($rekap as $rk): ?>
            <tr>
              <td><?= e($rk['nama_proyek']) ?></td>
              <td class="text-center"><?= (int)$rk['jumlah_tim'] ?></td>
              <td class="text-end"><?= (int)$rk['total_jam'] ?></td>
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
        <h2 class="h6">Pegawai Multi-Proyek <span class="badge text-bg-light border">Soal 5i</span></h2>
        <p class="text-muted small">Terlibat di lebih dari 2 proyek (HAVING).</p>
        <?php if (empty($multi)): ?>
          <div class="alert alert-secondary mb-0">Belum ada pegawai yang terlibat lebih dari 2 proyek.</div>
        <?php else: ?>
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Pegawai</th><th class="text-center">Jumlah Proyek</th><th class="text-end">Total Jam</th></tr></thead>
            <tbody>
            <?php foreach ($multi as $m): ?>
              <tr>
                <td class="fw-semibold"><?= e($m['nama']) ?> <span class="text-muted small"><?= e($m['jabatan']) ?></span></td>
                <td class="text-center"><span class="badge text-bg-primary"><?= (int)$m['jumlah_proyek'] ?> proyek</span></td>
                <td class="text-end"><?= (int)$m['total_jam'] ?> jam</td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if ($detailProyek): ?>
<div class="card mt-3 border-primary">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="h6 mb-0">Tim Proyek: <?= e($detailProyek['nama_proyek']) ?></h2>
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('proyek', ['cari' => $cari])) ?>">Tutup</a>
    </div>
    <div class="table-responsive">
    <table class="table table-sm align-middle mb-2">
      <thead class="table-light"><tr><th>Pegawai</th><th>Jabatan</th><th class="text-center">Jam Kerja</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      <?php if (empty($tim)): ?>
        <tr><td colspan="4" class="text-muted text-center">Belum ada penugasan pada proyek ini.</td></tr>
      <?php endif; ?>
      <?php foreach ($tim as $t): ?>
        <tr>
          <td class="fw-semibold"><?= e($t['nama']) ?></td>
          <td><?= e($t['jabatan']) ?></td>
          <td class="text-center"><?= (int)$t['jam_kerja'] ?> jam</td>
          <td class="text-end text-nowrap">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalUbahJam"
              onclick='siapkanUbahJam(<?= json_encode([
                  'id_pegawai' => (int)$t['id_pegawai'], 'id_proyek' => (int)$detailId,
                  'nama' => $t['nama'], 'jam' => (int)$t['jam_kerja'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Ubah Jam</button>
            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalLepas"
              onclick='siapkanLepas(<?= json_encode([
                  'id_pegawai' => (int)$t['id_pegawai'], 'id_proyek' => (int)$detailId, 'nama' => $t['nama'],
              ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Lepas</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <form class="row g-2 align-items-end" method="post" action="<?= e(url('proyek')) ?>">
      <input type="hidden" name="aksi" value="tugaskan">
      <input type="hidden" name="id_proyek" value="<?= (int)$detailId ?>">
      <input type="hidden" name="cari" value="<?= e($cari) ?>">
      <div class="col-md-5">
        <label class="form-label small mb-1">Tugaskan pegawai</label>
        <select class="form-select form-select-sm" name="id_pegawai" required>
          <option value="">— pilih pegawai —</option>
          <?php foreach ($pilihanPegawai as $pl): ?>
            <option value="<?= (int)$pl['id_pegawai'] ?>"><?= e($pl['nama']) ?> (<?= e($pl['jabatan']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Jam kerja</label>
        <input class="form-control form-control-sm" type="number" name="jam_kerja" min="1" value="8" required>
      </div>
      <div class="col-md-2">
        <button class="btn btn-sm btn-primary w-100">Tugaskan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Modal tambah/ubah proyek -->
<div class="modal fade" id="modalProyek" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="<?= e(url('proyek')) ?>">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalProyek">Tambah Proyek</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_proyek" id="p_id_proyek">
        <input type="hidden" name="cari" value="<?= e($cari) ?>">
        <div class="mb-3">
          <label class="form-label">Nama Proyek</label>
          <input class="form-control" name="nama_proyek" id="p_nama" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Departemen Penanggung Jawab</label>
          <select class="form-select" name="id_dept" id="p_id_dept" required>
            <option value="">— pilih —</option>
            <?php foreach ($dept as $d): ?>
              <option value="<?= (int)$d['id_dept'] ?>"><?= e($d['nama_dept']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-1">
          <label class="form-label">Anggaran (Rp)</label>
          <input class="form-control" type="number" step="1000000" min="0" name="anggaran" id="p_anggaran" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div></div>
</div>

<!-- Modal konfirmasi hapus proyek -->
<div class="modal fade" id="modalHapusProyek" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <form method="post" action="<?= e(url('proyek')) ?>">
      <div class="modal-body">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="id_proyek" id="hp_id_proyek">
        <p class="mb-0">Hapus proyek <strong id="hp_nama"></strong>? Proyek yang masih memiliki penugasan tidak dapat dihapus.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
      </div>
    </form>
  </div></div>
</div>

<!-- Modal ubah jam kerja -->
<div class="modal fade" id="modalUbahJam" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <form method="post" action="<?= e(url('proyek')) ?>">
      <div class="modal-body">
        <input type="hidden" name="aksi" value="ubah_jam">
        <input type="hidden" name="id_pegawai" id="uj_id_pegawai">
        <input type="hidden" name="id_proyek" value="<?= (int)$detailId ?>">
        <p>Ubah jam kerja <strong id="uj_nama"></strong> pada proyek ini:</p>
        <input class="form-control" type="number" name="jam_kerja" id="uj_jam" min="1" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div></div>
</div>

<!-- Modal konfirmasi lepas penugasan -->
<div class="modal fade" id="modalLepas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <form method="post" action="<?= e(url('proyek')) ?>">
      <div class="modal-body">
        <input type="hidden" name="aksi" value="lepas">
        <input type="hidden" name="id_pegawai" id="lp_id_pegawai">
        <input type="hidden" name="id_proyek" id="lp_id_proyek">
        <p class="mb-0">Lepas penugasan <strong id="lp_nama"></strong> dari proyek ini?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Lepas</button>
      </div>
    </form>
  </div></div>
</div>

<script>
function siapkanFormProyek(data) {
  document.getElementById('judulModalProyek').textContent = data ? 'Ubah Proyek' : 'Tambah Proyek';
  document.getElementById('p_id_proyek').value = data ? data.id_proyek : '';
  document.getElementById('p_nama').value = data ? data.nama_proyek : '';
  document.getElementById('p_id_dept').value = data ? data.id_dept : '';
  document.getElementById('p_anggaran').value = data ? data.anggaran : '';
}
function siapkanHapusProyek(data) {
  document.getElementById('hp_id_proyek').value = data.id;
  document.getElementById('hp_nama').textContent = data.nama;
}
function siapkanUbahJam(data) {
  document.getElementById('uj_id_pegawai').value = data.id_pegawai;
  document.getElementById('uj_nama').textContent = data.nama;
  document.getElementById('uj_jam').value = data.jam;
}
function siapkanLepas(data) {
  document.getElementById('lp_id_pegawai').value = data.id_pegawai;
  document.getElementById('lp_id_proyek').value = data.id_proyek;
  document.getElementById('lp_nama').textContent = data.nama;
}
</script>
