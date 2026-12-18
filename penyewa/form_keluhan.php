<?php
session_start();
if(!isset($_SESSION['penyewa'])){
  header("Location: ../");
  exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();

$id_user = (int) $_SESSION['penyewa'];

// ambil kamar yang sedang ditemapti penyewa
$kamar = $db->get('kamar', ['id_penyewa' => $id_user]);

$pesan ='';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $judul = trim($_POST['judul'] ?? '');
  $deskripsi = trim($_POST['deskripsi'] ?? '');
  $tfile =$_FILES['gambar'] ?? NULL;

  if(!$kamar){
    $pesan ='kamu belum ditempatkan di kamar, silahkan hubungi pemilik kos!';
  } elseif($judul === '' || $deskripsi === ''){
    $pesan ='judul dan deskripsi wajib di isi!';
  } elseif(!$tfile || $tfile['error'] !== UPLOAD_ERR_OK){
    $pesan ='gambar wajib di lampirkan';
  } elseif(!in_array($tfile['type'] , ['image/jpg','image/png','image/jpeg'])){
    $pesan ='lampiran harus file gambar( jpg/jpeg/png)!';
  } elseif($tfile['size'] / 1024 > 10240){
    $pesan ='ukuran file maksimal 10MB!';
  } else {
    $namafile = time(). '-' . basename($tfile['name']);

    $db->insert('keluhan', [
      'id_penyewa' => $id_user,
      'id_kamar' => (int) $kamar['id_kamar'],
      'judul' => $judul,
      'deskripsi' => $deskripsi,
      'gambar' => $namafile,
      'status' => 'menunggu'
    ]);
    move_uploaded_file($tfile['tmp_name'], "../assets/img3/$namafile");
    header("Location: index.php");
    exit;
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Laporan Keluhan | Kos Care</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <!-- Sesuaikan path ini dengan folder AdminLTE di proyekmu -->
  <link rel="stylesheet" href="../assets/css/adminlte.css" />
  <style>
    .app-sidebar { display: flex; flex-direction: column; }
    .app-sidebar .sidebar-wrapper { flex: 1 1 auto; min-height: 0; }
    .app-sidebar .sidebar-footer { flex-shrink: 0; }
  </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Header -->
  <!-- Sidebar -->
  <!-- Main -->
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid text-center">
        <h3 class="mb-0">Lapor keluhan yang anda alami di kos!</h3>
    </div>
    
    <div class="app-content d-flek align-items-center"
    style="min-height: calc(100vh - 150px);">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
          <form method="post" enctype="multipart/form-data">
            <div class="card-body">
              <?php if($pesan) :?>
                <div class="alert alert-danger"><?=htmlspecialchars($pesan) ?></div>
              <?php endif;?>

              <p class="text-secondry">Kamar: <?= $kamar ? htmlspecialchars($kamar['nomor_kamar']) : '-' ?></b></p>

              <div class="mb-3">
                <label class="form-label">Judul </label>
                <input type="text" name="judul" class="form-control" maxlength="100" required
                placeholder="Contoh: Lampu mati">
              </div>

              <div class="mb-3">
                <label class="form-label">Deskripsi </label>
                <textarea name="deskripsi" class="form-control" rows="4" required
                placeholder="Jelaskan kerusakan atau keluhan anda"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/png,/image/jpeg" required>
              </div>

            </div>
            <div class="card-footer">
              <button class="btn btn-primary">Kirim</button>
              <a href="index.php" class="btn btn-secondary">Batal</a>
            </div> 
          </form>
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