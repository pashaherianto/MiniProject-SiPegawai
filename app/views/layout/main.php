<?php
// [B] Layout utama: navbar atas, sidebar, area konten. Variabel: $judul, $page, $konten.
$menu = [
    'struktur'   => 'Struktur Organisasi',
    'pegawai'    => 'Pegawai',
    'departemen' => 'Departemen',
    'proyek'     => 'Proyek',
    'penggajian' => 'Penggajian',
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> – SiPegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar topbar px-3">
    <a class="navbar-brand fw-semibold text-white" href="<?= url('beranda') ?>">SiPegawai</a>
    <span class="small text-white-50">
      Data per tanggal acuan: <?= format_tanggal(TANGGAL_ACUAN) ?> &nbsp;|&nbsp; Staf SDM
    </span>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <aside class="col-md-2 sidebar py-3">
        <div class="nav flex-column">
          <?php foreach ($menu as $kunci => $label): ?>
            <a class="nav-link <?= $page === $kunci ? 'active' : '' ?>" href="<?= url($kunci) ?>"><?= e($label) ?></a>
          <?php endforeach; ?>
        </div>
      </aside>

      <main class="col-md-10 p-4">
        <?php foreach (flash_ambil() as $f): ?>
          <div class="alert alert-<?= e($f['tipe']) ?> alert-dismissible fade show" role="alert">
            <?= e($f['pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        <?php endforeach; ?>

        <h1 class="h4 mb-3"><?= e($judul) ?></h1>
        <?= $konten ?>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
