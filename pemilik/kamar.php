<?php
session_start();

if(!isset($_SESSION['pemilik'])){
    header("location: ../"); 
    exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();

$kamar =[];
$kamar = $db->sql("SELECT * FROM kamar ORDER BY nomor_kamar");

foreach ($kamar as $i => $k){
    $nama = '';
    $selesai ='';
    if (!empty($k['id_penyewa'])){
        $u = $db->get('users', ['id_user' => $k['id_penyewa']]);
        $nama = $u ? $u['nama'] : '';

        $s = $db->get('masa_sewa', ['id_kamar' => $k['id_kamar'], 'status'=>'aktif']);
        $selesai = $s ? $s['tanggal_selesai'] : '';
    }
    $kamar[$i]['nama_penyewa'] = $nama;
    $kamar[$i]['tanggal_selesai'] = $selesai;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>kamar | Kos Care</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <!-- Sesuaikan path ini dengan folder AdminLTE di proyekmu -->
  <link rel="stylesheet" href="../assets/css/adminlte.css" />
  <style>
    .app-sidebar { display: flex; flex-direction: column; }
    .app-sidebar .sidebar-wrapper { flex: 1 1 auto; min-height: 0; }
    .app-sidebar .sidebar-footer { flex-shrink: 0; }

    /* Peta kamar */
    
  </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Header -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Layar penuh"><i class="bi bi-arrows-fullscreen"></i></a></li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="" class="brand-link">
        <i class="bi bi-house-heart-fill ms-3 me-2 fs-4 text-warning"></i>
        <span class="brand-text fw-semibold">Kos Care</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" id="navigation">
          <li class="nav-item"><a href="index.php" class="nav-link active"><i class=""></i><p>Dashboard</p></a></li>
          <li class="nav-item"><a href="kamar.php" class="nav-link"><i class=""></i><p>Kamar</p></a></li>
          <li class="nav-item"><a href="pembayaran.php" class="nav-link"><i class=""></i><p>Pembayaran</p></a></li>
          <li class="nav-item"><a href="keluhan.php" class="nav-link"><i class=""></i><p>Keluhan</p></a></li>
        </ul>
      </nav>
    </div>
    <div class="sidebar-footer border-top border-secondary p-2">
      <div class="dropup">
        <a href="#" class="d-flex align-items-center text-decoration-none text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center me-2 fw-bold" style="width:36px;height:36px">B</span>
          <span><?= htmlspecialchars(ucfirst($_SESSION['nama_pemilik']))?><small class="d-block text-secondary">Pemilik</small></span>
        </a>
        <ul class="dropdown-menu shadow">
          <li><a class="dropdown-item" href="profil.php">Profil</a></li>
          <li><hr class="dropdown-divider" /></li>
          <li><a class="dropdown-item text-danger" href="../logout.php">Keluar</a></li>
        </ul>
      </div>
    </div>
  </aside>

  <!-- Main -->
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-sm-6"><h3 class="mb-0">Kamar</h3><small class="text-secondary"></small></div>
          <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="tambah_penghuni.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i>Tambah penghuni</a>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        <div class="row g-3">
          <!-- Peta kamar -->
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Kamar</h3>
                <div class="card-tools legend d-none d-md-block">
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Kamar</th><th>Penghuni</th><th>Harga</th><th>Tanggal Selesai</th><th>Status</th><th>aksi</th></tr></thead>
                            <tbody>
                                <?php foreach ($kamar as $k):
                                $status = strtolower($k['status']);
                                $badge =['terisi'=>'success','kosong'=>'secondary','perbaikan'=>'warning'][$status] ?? 'secondary';
                                $adapenghuni = !empty($k['id_penyewa']);
                            ?>
                            <tr>
                                <td><b><?=htmlspecialchars($k['nomor_kamar'])?></b></td>
                                <td><?= $adapenghuni ? htmlspecialchars($k['nama_penyewa']) : '<span class="text-secondary">-</span>' ?></td>
                                <td>Rp <?= number_format($k['harga'],0,',','.') ?></td>
                                <td>
                                  <?php if(!empty($k['tanggal_selesai'])): ?>
                                    <?= date('d-m-Y', strtotime($k['tanggal_selesai']))?>
                                  <?php else: ?>
                                    <span class="text-secondary">-</span>
                                    <?php endif;?>
                                  </td>

                                <td><span class="badge text-bg-<?= $badge ?>"><?= ucfirst($status)?></span></td>
                                <td>
                                        <?php if($adapenghuni): ?>
                                            <form method="post" action="hapus_penyewa.php" class="d-inline"
                                            onsubmit="return confirm('hapus penghuni dari kamarr <?=htmlspecialchars($k['nomor_kamar']) ?>?')">
                                            <input type="hidden" name="id" value="<?= (int) $k['id_kamar'] ?>">
                                            <button class="btn btn-danger btn-sm"><i class="bi bi-person-x"></i>Hapus penghuni</button>
                                            </form>
                                        <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                                </table>
                </div>
            </div>
        </div>
    </div>
  </main>

  <footer class="app-footer"><strong>Kos Care</strong> &copy; 2026</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
 