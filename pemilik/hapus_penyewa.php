<?php
session_start();
if(!isset($_SESSION['pemilik'])){
    header("Location: ../");
    exit;
}

require_once __DIR__ . '/../config.php';
$db = new Database();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int)($_POST['id'] ?? 0);

    $sewa = $db->getWhere('masa_sewa', ['id_kamar' => $id, 'status' => 'aktif']);

    foreach($sewa as $s){
        // 1. tutup sewa, tanggal selesai jadi hari ini
        $db->save('masa_sewa',
            ['status' => 'selesai', 'tanggal_selesai' => date('Y-m-d')],
            ['id_sewa' => $s['id_sewa']]
        );

        // 2. hapus tagihan yang belum dibayar (yang lunas tetap aman)
        $db->del('pembayaran', ['id_sewa' => $s['id_sewa'], 'status' => 'belum']);
    }
    // 3. kosongkan kamar (pakai sql() supaya id_penyewa benar-benar NULL)
    try {
        $db->sql("UPDATE kamar SET id_penyewa = NULL, status = 'kosong' WHERE id_kamar = $id");
    } catch (Throwable $e) {}
}
header("Location: kamar.php");
exit;