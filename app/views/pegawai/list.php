<?php
// [B] View Data Pegawai (wireframe 5.1): sumber view v_pegawai_dept + self join atasan.
$paramPaginasi = [];
if ($cari !== '') { $paramPaginasi['cari'] = $cari; }
if ($idDept !== null) { $paramPaginasi['id_dept'] = $idDept; }
?>
<div class="d-flex flex-wrap gap-2 mb-3">
  <form class="d-flex gap-2 flex-grow-1" method="get" action="<?= BASE_URL ?>/index.php">
    <input type="hidden" name="page" value="pegawai">
    <input class="form-control" type="search" name="cari" placeholder="Cari nama/jabatan..."
           value="<?= e($cari) ?>" style="max-width:280px">
    <select class="form-select" name="id_dept" style="max-width:220px" onchange="this.form.submit()">
      <option value="">Semua departemen</option>
      <?php foreach ($dept as $d): ?>
        <option value="<?= (int)$d['id_dept'] ?>" <?= $idDept === (int)$d['id_dept'] ? 'selected' : '' ?>>
          <?= e($d['nama_dept']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Cari</button>
  </form>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPegawai"
          onclick="siapkanFormPegawai()">+ Tambah Pegawai</button>
</div>

<div class="card"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead class="table-light">
    <tr>
      <th>Nama</th><th>Jabatan</th><th>Departemen</th><th>Atasan</th>
      <th class="text-end">Gaji</th><th class="text-center">Proyek</th><th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php if (empty($pegawai)): ?>
    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pegawai yang cocok.</td></tr>
  <?php endif; ?>
  <?php foreach ($pegawai as $p): ?>
    <?php
      $anomali = $p['id_atasan'] !== null && $p['gaji_atasan'] !== null && (float)$p['gaji'] > (float)$p['gaji_atasan']; // 5j
      $tanpaProyek = (int)$p['jumlah_proyek'] === 0; // 5g
    ?>
    <tr class="<?= $anomali ? 'baris-anomali' : '' ?>">
      <td class="fw-semibold"><?= e($p['nama']) ?></td>
      <td><?= e($p['jabatan']) ?></td>
      <td><?= e($p['nama_dept']) ?></td>
      <td><?= e($p['atasan']) ?></td>
      <td class="text-end"><?= format_rupiah($p['gaji']) ?></td>
      <td class="text-center">
        <?php if ($tanpaProyek): ?>
          <span class="badge badge-tanpa-proyek">tanpa proyek</span>
        <?php else: ?>
          <?= (int)$p['jumlah_proyek'] ?>
        <?php endif; ?>
      </td>
      <td class="text-end text-nowrap">
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPegawai"
          onclick='siapkanFormPegawai(<?= json_encode([
              'id_pegawai' => (int)$p['id_pegawai'], 'nama' => $p['nama'], 'jabatan' => $p['jabatan'],
              'gaji' => (float)$p['gaji'], 'id_dept' => (int)($p['id_dept'] ?? 0),
              'id_atasan' => $p['id_atasan'] !== null ? (int)$p['id_atasan'] : '',
          ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Ubah</button>
        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus"
          onclick='siapkanHapus(<?= json_encode([
              'id' => (int)$p['id_pegawai'], 'nama' => $p['nama'],
          ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>Hapus</button>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div></div>
<?= render_paginasi($total, $perHalaman, 'pegawai', $paramPaginasi) ?>

<p class="text-muted small mt-2 mb-0">
  <span class="d-inline-block me-3"><span class="legend-kotak" style="background:#fdecea"></span> Merah: gaji lebih besar dari atasan langsung (Soal 5j)</span>
  <span class="d-inline-block"><span class="legend-kotak" style="background:#f08c2e"></span> Oranye: belum ditugaskan ke proyek (Soal 5g)</span>
</p>

<!-- Modal tambah/ubah pegawai -->
<div class="modal fade" id="modalPegawai" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="post" action="<?= e(url('pegawai')) ?>">
      <div class="modal-header">
        <h5 class="modal-title" id="judulModalPegawai">Tambah Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_pegawai" id="f_id_pegawai">
        <input type="hidden" name="cari" value="<?= e($cari) ?>">
        <input type="hidden" name="hal" value="<?= (int)$hal ?>">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input class="form-control" name="nama" id="f_nama" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jabatan</label>
          <input class="form-control" name="jabatan" id="f_jabatan" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Gaji (Rp)</label>
          <input class="form-control" type="number" step="50000" min="1" name="gaji" id="f_gaji" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Departemen</label>
          <select class="form-select" name="id_dept" id="f_id_dept" required>
            <option value="">— pilih —</option>
            <?php foreach ($dept as $d): ?>
              <option value="<?= (int)$d['id_dept'] ?>"><?= e($d['nama_dept']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-1">
          <label class="form-label">Atasan</label>
          <select class="form-select" name="id_atasan" id="f_id_atasan">
            <option value="">— tanpa atasan —</option>
            <?php foreach ($pilihan as $pl): ?>
              <option value="<?= (int)$pl['id_pegawai'] ?>"><?= e($pl['nama']) ?> (<?= e($pl['jabatan']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">Atasan harus pegawai yang sudah ada dan bukan dirinya sendiri.</div>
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
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"><div class="modal-content">
    <form method="post" action="<?= e(url('pegawai')) ?>">
      <div class="modal-body">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="id_pegawai" id="h_id_pegawai">
        <input type="hidden" name="cari" value="<?= e($cari) ?>">
        <input type="hidden" name="hal" value="<?= (int)$hal ?>">
        <p class="mb-0">Hapus pegawai <strong id="h_nama"></strong>? Pegawai yang masih memiliki bawahan atau penugasan proyek tidak dapat dihapus.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
      </div>
    </form>
  </div></div>
</div>

<script>
function siapkanFormPegawai(data) {
  document.getElementById('judulModalPegawai').textContent = data ? 'Ubah Pegawai' : 'Tambah Pegawai';
  document.getElementById('f_id_pegawai').value = data ? data.id_pegawai : '';
  document.getElementById('f_nama').value = data ? data.nama : '';
  document.getElementById('f_jabatan').value = data ? data.jabatan : '';
  document.getElementById('f_gaji').value = data ? data.gaji : '';
  document.getElementById('f_id_dept').value = data ? data.id_dept : '';
  document.getElementById('f_id_atasan').value = data ? data.id_atasan : '';
}
function siapkanHapus(data) {
  document.getElementById('h_id_pegawai').value = data.id;
  document.getElementById('h_nama').textContent = data.nama;
}
</script>
