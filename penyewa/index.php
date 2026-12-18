<?php
session_start();

if(!isset($_SESSION['penyewa'])){
    header("location: ../"); 
    exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();

$id_user = (int) $_SESSION['penyewa'];
require_once '../tagihan_otomatis.php';

$kamar = $db->get('kamar' , ['id_penyewa' => $id_user]);

$daftarsewa = $db->getWhere('masa_sewa', ['id_penyewa' => $id_user]);
$sewa = end($daftarsewa);

$tagihan = [];
if($sewa){
  foreach ($db->getWhere('pembayaran',['id_sewa' => $sewa['id_sewa']]) as $p){
    if($p['tanggal_bayar'] == NULL){
      $tagihan[] = $p;
    }
  }
}

$keluhan = array_reverse($db->getWhere('keluhan', ['id_penyewa' => $id_user]));
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Dashboard | Kos Care</title>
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
    .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(88px, 1fr)); gap: .6rem; }
    .room { border-radius: .5rem; padding: .55rem .6rem; border: 1px solid transparent; cursor: pointer; min-height: 72px; }
    .room b { display: block; font-size: 1rem; }
    .room small { font-size: .72rem; opacity: .9; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .room.terisi   { background: #0f766e; color: #fff; }
    .room.kosong   { background: transparent; border: 1.5px dashed var(--bs-secondary-color); color: var(--bs-body-color); }
    .room.telat    { background: #f59e0b; color: #1f1300; }
    .room.perbaikan{ background: var(--bs-secondary-bg); color: var(--bs-secondary-color); }
    .legend span { display: inline-flex; align-items: center; gap: .35rem; margin-right: 1rem; font-size: .82rem; }
    .legend i { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }

    /* Grafik batang sederhana */
    .bars { display: flex; align-items: flex-end; gap: .9rem; height: 180px; padding-top: .5rem; }
    .bars div { flex: 1; text-align: center; font-size: .75rem; }
    .bars .bar { background: #0f766e; border-radius: .35rem .35rem 0 0; margin-bottom: .3rem; }
    .bars div:last-child .bar { background: #f59e0b; }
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
      <a href="index.php" class="brand-link">
        <i class="bi bi-house-heart-fill ms-3 me-2 fs-4 text-warning"></i>
        <span class="brand-text fw-semibold">Kos Care</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" id="navigation">
          <li class="nav-item"><a href="index.php" class="nav-link active"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p></a></li>
          <li class="nav-item"><a href="form_keluhan.php" class="nav-link"><i class="nav-icon bi bi-door-open"></i><p>lapor Keluhan</p></a></li>
        </ul>
      </nav>
    </div>
    <div class="sidebar-footer border-top border-secondary p-2">
      <div class="dropup">
        <a href="#" class="d-flex align-items-center text-decoration-none text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center me-2 fw-bold" style="width:36px;height:36px">B</span>
          <span><?= htmlspecialchars(ucfirst($_SESSION['nama_penyewa']))?><small class="d-block text-secondary">Penyewa</small></span>
        </a>
        <ul class="dropdown-menu shadow">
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
          <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3><small class="text-secondary"></small></div>
          <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        <?php if ($kamar) { ?>

      <div class="row g-3">

        <div class="col-lg-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">kamar saya</h3></div>
            <div class="card-body">
              <p class="mb-1">Nomor kamar: <b><?= $kamar['nomor_kamar'] ??'-' ?></b></p>
              <p class="mb-1">harga: Rp <?= number_format($kamar['harga'],0,',','.')?></p>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Masa sewa</h3></div>
            <div class="card-body">
              <?php if($sewa) {?>
              <p class="mb-1">Mulai: <b><?= date('Y-m-d', strtotime($sewa['tanggal_mulai']))?></b></p>
              <p class="mb-1">Selesai: <b><?= date('Y-m-d', strtotime($sewa['tanggal_selesai']))?></b></p>
              <?php } else {?>
              Belum ada data masa sewa
              <?php } ?>
            </div>
          </div>
       </div>
            
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead><tr><th>jatuh Tempo</th><th>Jumlah</th<tr></thead>
              <tbody>
                <?php foreach($tagihan as $t) {?>
                <tr>
                <td><?= date('Y-m-d', strtotime($t['bulan_tagihan'])) ?></td>
                <td> Rp <?= number_format($t['jumlah'],0,',','.')?></td>
                </tr>
                <?php } ?>
              </tbody>
          </table>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Keluhan Saya</h3></div>
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead><tr><th>judul</th><th>Deskripsi</th><th>Tanggal</th><th>Gambar</th><th>Status</th></tr></thead>
                  <tbody>
                    <?php foreach($keluhan as $kl) {?>
                    <tr>
                      <td><?= htmlspecialchars($kl['judul'])?></b>
                      <td><?= htmlspecialchars($kl['deskripsi'])?></b>
                      <td><?= date('Y-m-d', strtotime($kl['tanggal'])) ?></td>
                       <td>
                          <a href="../assets/img3/<?= htmlspecialchars($kl['gambar'])?>" target="_blank">
                          <img src="../assets/img3/<?= htmlspecialchars($kl['gambar']) ?>" alt="Gambar Keluhan" style="height:48px">  
                          </a>
</td>
                      <td><?= $kl['status'] ?></td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div> 
            </div>      
          </div>
        </div>
      </div>
      <?php } else {?>
      <div class="alert alert-info">
        Kamu belum ditempatkan dikamar, silahkan hubungi pemilik kos
    </div> 
    <?php } ?>

        <!-- Statistik -->
          <!-- Peta kamar -->
          <!-- Tagihan jatuh tempo -->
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