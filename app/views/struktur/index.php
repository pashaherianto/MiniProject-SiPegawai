<?php
// [B] View Struktur Organisasi: bagan atasan–bawahan (5a) + rentang kendali (5f).

/** Render pohon organisasi secara rekursif (bagan dibangun di sisi aplikasi). */
$renderBagan = function (array $simpul, int $kedalaman = 0) use (&$renderBagan): void {
    foreach ($simpul as $p) {
        $menonjol = $kedalaman === 0;
        echo '<li class="bagan-simpul' . ($menonjol ? ' bagan-akar' : '') . '">';
        echo '<div class="bagan-kartu">';
        echo '<div class="fw-semibold">' . e($p['nama']) . '</div>';
        echo '<div class="small text-muted">' . e($p['jabatan']) . ' · ' . e($p['nama_dept'] ?? '–') . '</div>';
        echo '<div class="small">' . format_rupiah($p['gaji']) . '</div>';
        if ($menonjol) {
            echo '<span class="badge text-bg-secondary mt-1">Puncak organisasi</span>';
        }
        echo '</div>';
        if (!empty($p['bawahan'])) {
            echo '<ul class="bagan-cabang">';
            $renderBagan($p['bawahan'], $kedalaman + 1);
            echo '</ul>';
        }
        echo '</li>';
    }
};
?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Bagan Organisasi <span class="badge text-bg-light border">Soal 5a</span></h2>
        <p class="text-muted small mb-3">Dibentuk dari relasi rekursif <code>id_atasan</code> (LEFT self join); pohon disusun di sisi aplikasi dari query tanpa subquery.</p>
        <?php if (empty($bagan)): ?>
          <div class="alert alert-secondary mb-0">Belum ada data pegawai.</div>
        <?php else: ?>
          <ul class="bagan list-unstyled"><?php $renderBagan($bagan); ?></ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6">Rentang Kendali <span class="badge text-bg-light border">Soal 5f</span></h2>
        <p class="text-muted small">Atasan dengan minimal 3 bawahan langsung (self join + HAVING).</p>
        <table class="table table-sm align-middle">
          <thead><tr><th>Atasan</th><th>Jabatan</th><th class="text-end">Bawahan</th></tr></thead>
          <tbody>
          <?php if (empty($kendali)): ?>
            <tr><td colspan="3" class="text-muted">Tidak ada atasan dengan ≥ 3 bawahan.</td></tr>
          <?php endif; ?>
          <?php foreach ($kendali as $k): ?>
            <tr>
              <td class="fw-semibold"><?= e($k['nama']) ?></td>
              <td><?= e($k['jabatan']) ?></td>
              <td class="text-end"><span class="badge text-bg-primary"><?= (int)$k['jumlah_bawahan'] ?> bawahan</span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
