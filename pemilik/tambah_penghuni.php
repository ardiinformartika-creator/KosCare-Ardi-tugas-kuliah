<?php
session_start();
if(!isset($_SESSION['pemilik'])){
    header("Location: ../");
    exit;
}
require_once __DIR__ . '/../config.php';
$db = new Database();

if(isset($_POST['csimpan'])){
  $id_user = (int) $_POST['id_user'];
  $id_kamar = (int) $_POST['id_kamar'];
  $mulai = $_POST['tanggal_masuk'];
  $selesai = date('Y-m-d' , strtotime($mulai . '+' .(int) $_POST['durasi'] .'month'));

  $kamar = $db->get('kamar', ['id_kamar' => $id_kamar]);

  $db->insert('masa_sewa',[
  'id_penyewa' => $id_user,
  'id_kamar' => $id_kamar,
  'tanggal_mulai' => $mulai,
  'tanggal_selesai' => $selesai,
  'harga_sewa' => $kamar['harga']
  ]);

  $db->save('kamar',
  ['id_penyewa' => $id_user, 'status' => 'terisi'],
  ['id_kamar' => $id_kamar],
  );
  header("Location: index.php");
  exit;
}
  $penyewa = $db->getWhere('users',['role' => 'penyewa']);
  $kamarKosong = $db->getWhere('kamar',['status' => 'kosong']);

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Tambah Penghuni | Kos Care</title>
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
    <div class="app-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Masukkan data dengan benar</h3>
          </div>
          <div class="card-body">
            <form method="POST" action="">

              <div class="mb-2">
                <label class="form-label">Penyewa</label>
                <select name="id_user" class="form-select form-select-sm" required>
                  <option value="">-- Pilih Penyewa --</option>
                  <?php foreach ($penyewa as $p): ?>
                    <option value="<?= $p['id_user'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="mb-2">
                <label class="form-label">Kamar</label>
                <select name="id_kamar" class="form-select form-select-sm" required>
                  <option value="">-- Pilih Kamar Kosong --</option>
                  <?php foreach ($kamarKosong as $k): ?>
                    <option value="<?= $k['id_kamar'] ?>"><?= htmlspecialchars($k['nomor_kamar']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control form-control-sm" required>
              </div>
              <div class="mb-3">
                <div class="form-label">Lama Masa Sewa</div>
                <select name="durasi" class="form-select form-select-sm" required>
                  <option value="1">1 bulan </option>
                  <option value="3">3 bulan </option>
                  <option value="6">6 bulan </option>
                  <option value="1">1 tahun </option>
                </select>
                </div>
              <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary btn-sm">
            </form>
          </div>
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