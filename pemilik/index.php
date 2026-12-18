<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();

if(!isset($_SESSION['pemilik'])){
    header("location: ../"); 
    exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();
require_once '../tagihan_otomatis.php';

// sewa segera berakhir
$hariini = date('Y-m-d');
$batas = date('Y-m-d', strtotime('+7 days'));

$berakhir = [];
foreach ($db->show('masa_sewa') as $s){
  if($s['tanggal_selesai'] >= $hariini && $s['tanggal_selesai'] <= $batas){
    $berakhir[] = $s;
  }
}

//pemasukan bulan ini
$masuk = 0;
foreach ($db->show('pembayaran') as $p){
  if($p['tanggal_bayar'] != NULL && date('Y-m' , strtotime($p['tanggal_bayar'])) == date('Y-m')){
    $masuk += $p['jumlah'];
  }
}
//tagihan 
$tagihan = [];
foreach ($db->show('pembayaran') as $p){
  if($p['tanggal_bayar'] == NULL){
    $tagihan[] = $p;
  }
}

//belum bayar
$belum = count($tagihan);

//keluhan terbuka
$terbuka = 0;
foreach ($db->show('keluhan') as $k){
  if($k['status'] != 'selesai'){
    $terbuka++;
  }
}

//ubah status keluhan
if(isset($_GET['proses'])){
  $db->save('keluhan',['status' => 'proses'], ['id_keluhan' => (int) $_GET['proses']]);
}
if(isset($_GET['selesai'])){
  $db->save('keluhan',['status' => 'selesai'], ['id_keluhan' => (int) $_GET['selesai']]);
  header("Location: index.php");
  exit;
}

 //ambil data kamar
$kamar = $db->show('kamar');
$terisi = $db->countWhere('kamar', ['status' => 'terisi']);

//tagihan bbelum di bayar
$tagihan = [];
foreach ($db->show('pembayaran') as $p){
  if($p['tanggal_bayar'] == NULL){
    $tagihan[] = $p;
  }
}

if(isset($_POST['lunas'])){
  $db->save(
    'pembayaran',
    ['tanggal_bayar' => date('Y-m-d'),
    'status' => 'lunas'
    ],
    ['id_pembayaran' => (int) $_POST['id_pembayaran']]
  );
  header("Location: index.php");
  exit;
}

//status keluhan
if(isset($_POST['ubah_status'])){
  $pilihan =['menunggu','proses','selesai'];

  if(in_array($_POST['status'], $pilihan)){
    $db->save(
      'keluhan',
      ['status' => $_POST['status']],
      ['id_keluhan' => (int) $_POST['id_keluhan']]
    );
  }
  header("Location: index.php");
}

//keluhan 
$keluhan =$db->sql("SELECT keluhan.id_keluhan , keluhan.judul,keluhan.status, keluhan.tanggal , kamar.nomor_kamar, users.nama
FROM keluhan 
JOIN kamar ON kamar.id_kamar = keluhan.id_kamar
JOIN users ON users.id_user = keluhan.id_penyewa
WHERE keluhan.status != 'selesai'
ORDER BY keluhan.tanggal DESC LIMIT 5");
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
          <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3><small class="text-secondary">Ringkasan Kos </small></div>
          <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <a href="tambah_penghuni.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Tambah penghuni</a>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">

        <!-- Statistik -->
        <div class="row g-3 mb-3">
          <div class="col-6 col-lg-3">
            <div class="small-box text-bg-success"><div class="inner"><h3><?=$terisi ?></h3>
            <p>Kamar terisi</p></div><i class="small-box-icon bi bi-door-closed-fill"></i></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="small-box text-bg-primary"><div class="inner"><h3>Rp <?= number_format($masuk , 0,',','.')?></h3><p>Pemasukan bulan ini</p></div><i class="small-box-icon bi bi-wallet2"></i></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="small-box text-bg-warning"><div class="inner"><h3><?= $belum ?></h3><p>Belum Bayar</p><p></p></div><i class="small-box-icon bi bi-hourglass-split"></i></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="small-box text-bg-danger"><div class="inner"><h3><?= $terbuka ?></h3><p>Keluhan terbuka</p></div><i class="small-box-icon bi bi-exclamation-triangle-fill"></i></div>
          </div>
        </div>

        <div class="row g-3">
          <!-- Peta kamar -->
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Peta kamar</h3>
                <div class="card-tools legend d-none d-md-block">
                  <span><i style="background:#0f766e"></i>Terisi</span>
                  <span><i style="border:1.5px dashed #888"></i>Kosong</span>
                  <span><i style="background:#f59e0b"></i>Belum bayar</span>
                  <span><i style="background:#9ca3af"></i>Perbaikan</span>
                </div>
              </div>
              <div class="card-body">
                <p class="fw-semibold mb-2">kamar</p>
                <div class="room-grid mb-4">
                  <?php foreach($kamar as $row): ?>
                    <?php 
                    $nama = 'kosong';
                    if($row['id_penyewa'] != NULL){
                      $penyewa = $db->get('users', ['id_user' => $row ['id_penyewa']]);
                      $nama = $penyewa['nama'];
                    }
                  ?>
                  <div class="room <?= $row['status'] ?>">
                    <b><?= $row['nomor_kamar'] ?></b>
                    <small> <?= htmlspecialchars($nama)?></small>
                  </div>
                  <?php endforeach; ?>
              </div>
            </div>
          </div>
                  </div>
      
          <!-- Tagihan jatuh tempo -->
          <div class="col-lg-7">
            <div class="card">
              <div class="card-header"><h3 class="card-title">Tagihan belum dibayar</h3>
                <div class="card-tools"><a href="pembayaran.php" class="btn btn-tool">Lihat semua</a></div></div>
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead><tr><th>Kamar</th><th>Penghuni</th><th>Jatuh tempo</th><th>Jumlah</th><th class="text-end">Aksi</th></tr></thead>
                  <tbody>
                    <?php foreach ($tagihan as $t):
                    $s = $db->get('masa_sewa', ['id_sewa' => $t['id_sewa']]);
                    $k = $db->get('kamar', ['id_kamar' => $s['id_kamar']]);
                    $u = $db->get('users', ['id_user' => $s['id_penyewa']]);
                  ?>
                  <tr>
                    <td><?=$k['nomor_kamar'] ?></td>
                    <td><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= $t['bulan_tagihan']?></td>
                    <td>Rp <?= number_format($t['jumlah'],0,',','.')?></td>
                    <td class="text-end">
                      <form method="POST">
                        <input type="hidden" name="id_pembayaran" value="<?= $t['id_pembayaran']?>">
                      <button type="submit"  name="lunas" class="btn btn-sm btn-success">Tandai Lunas</button>
                      </form>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Keluhan & kontrak -->
          <div class="col-lg-5">
            <div class="card mb-3">
              <div class="card-header"><h3 class="card-title">Keluhan terbaru</h3></div>
              <ul class="list-group list-group-flush">
                <?php foreach($keluhan as $k): ?>
                  <li class="list-group-item">
                    <b><?= htmlspecialchars($k['judul']) ?></b>
                    <small class="d-block text-secondary">
                      kamar <?= $k['nomor_kamar'] ?> - <?=htmlspecialchars($k['nama'])?>,
                      <?= date('d-m-Y', strtotime($k['tanggal']))?>
                    </small>
                    <small class="d-block">Status: <?= $k['status'] ?></small>
                    <a href="?proses=<?= $k['id_keluhan'] ?>" class="btn btn-primary btn-sm">Proses</a>
                    <a href="?selesai=<?= $k['id_keluhan'] ?>" class="btn btn-success btn-sm" 
                    onclick="return confirm('Yakin Keluhan ini sudah selesai?!')">Selesai</a>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              
            <div class="card mb-3">
              <div class="card-header">
                <h3 class="card-title">Masa Sewa segera berakhir</h3>
              </div>
              <ul class="list-group list-group-flush">
                <?php foreach($berakhir as $b):
                $k = $db->get('kamar', ['id_kamar' => $b['id_kamar']]);
                $u = $db->get('users' , ['id_user' => $b['id_penyewa']]);
                ?>
                <li class="list-group-item">
                  <b>Kamar <?= $k['nomor_kamar'] ?></b> - <?= htmlspecialchars($u['nama']) ?>
                  <small class="d-block text-secondary">Berakhir <?= date('d-m-Y' , strtotime($b['tanggal_selesai']))  ?>
                </small>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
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