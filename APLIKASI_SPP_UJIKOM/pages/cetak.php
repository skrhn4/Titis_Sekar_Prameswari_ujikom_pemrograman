<?php
$id = $_GET['id'] ?? '';
$q = mysqli_query($koneksi, "SELECT p.*, s.nama, s.nis FROM tabel_pembayaran p LEFT JOIN tabel_siswa s ON p.nisn=s.nisn WHERE p.id_pembayaran='$id'");
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Bukti Pembayaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="print-body">
<div class="struk">
    <h2>BUKTI PEMBAYARAN SPP</h2>
    <hr>
    <?php if($data): ?>
    <p>ID Pembayaran: <?= $data['id_pembayaran'] ?></p>
    <p>NISN: <?= $data['nisn'] ?></p>
    <p>Nama: <?= $data['nama'] ?></p>
    <p>Tanggal Bayar: <?= $data['tgl_bayar'] ?></p>
    <p>Jumlah Bulan: <?= $data['jumlah_bulan'] ?></p>
    <p>Nominal Bayar: <?= $data['nominal_bayar'] ?></p>
    <p>Jumlah Bayar: <?= $data['jumlah_bayar'] ?></p>
    <p>Kembalian: <?= $data['kembalian'] ?></p>
    <p>Status: <?= $data['status'] ?></p>
    <hr>
    <p class="center">Terima kasih</p>
    <button onclick="window.print()">Cetak</button>
    <?php else: ?>
    <p>Data tidak ditemukan.</p>
    <?php endif; ?>
</div>
</body>
</html>
