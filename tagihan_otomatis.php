<?php
$batas = date('Y-m-d', strtotime('+7 days'));

foreach ($db->getWhere('masa_sewa', ['status' => 'aktif'])as $s){
    for ($i = 1; $i <= 12 ; $i++){
        
        $jatuhtempo = date('Y-m-d', strtotime($s['tanggal_mulai'] . ' +' . $i . ' month'));

        if ($jatuhtempo >= $s['tanggal_selesai']) break;
        if ($jatuhtempo > $batas) break;

        $ada = $db->countWhere('pembayaran', [
            'id_sewa'       => $s['id_sewa'],
            'bulan_tagihan' => $jatuhtempo
        ]);

        if ($ada == 0) {
            $db->insert('pembayaran', [
                'id_sewa'       => $s['id_sewa'],
                'bulan_tagihan' => $jatuhtempo,
                'jumlah'        => $s['harga_sewa'],
                'status'        => 'belum'
            ]);
        }
    }
}