<?php
// [B] View Beranda: kartu ringkasan + grafik Chart.js + proyek terbesar.
?>
<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="card kartu-ringkas h-100"><div class="card-body">
      <div class="text-muted small">Total Pegawai</div>
      <div class="fs-3 fw-semibold"><?= (int)$ringkasan['pegawai'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card kartu-ringkas h-100"><div class="card-body">
      <div class="text-muted small">Departemen</div>
      <div class="fs-3 fw-semibold"><?= (int)$ringkasan['departemen'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card kartu-ringkas h-100"><div class="card-body">
      <div class="text-muted small">Proyek Aktif</div>
      <div class="fs-3 fw-semibold"><?= (int)$ringkasan['proyek'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card kartu-ringkas h-100"><div class="card-body">
      <div class="text-muted small">Total Beban Gaji</div>
      <div class="fs-5 fw-semibold mt-1"><?= format_rupiah($ringkasan['beban_gaji']) ?></div>
    </div></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Beban Gaji per Departemen</h2>
      <canvas id="grafikGaji" height="140"></canvas>
    </div></div>
  </div>
  <div class="col-lg-5">
    <div class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Proyek dengan Anggaran Terbesar</h2>
      <table class="table table-sm align-middle">
        <thead><tr><th>Proyek</th><th>Departemen</th><th class="text-end">Anggaran</th></tr></thead>
        <tbody>
        <?php foreach ($proyekTop as $p): ?>
          <tr>
            <td><?= e($p['nama_proyek']) ?> <span class="text-muted small">(<?= (int)$p['jumlah_tim'] ?> tim)</span></td>
            <td><?= e($p['nama_dept']) ?></td>
            <td class="text-end"><?= format_rupiah($p['anggaran']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('grafikGaji');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($gajiDept, 'nama_dept')) ?>,
    datasets: [{
      label: 'Total gaji',
      data: <?= json_encode(array_map('floatval', array_column($gajiDept, 'total_gaji'))) ?>,
      backgroundColor: 'rgba(31, 78, 95, .75)'
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { ticks: { callback: v => 'Rp' + Number(v).toLocaleString('id-ID') } } }
  }
});
</script>
