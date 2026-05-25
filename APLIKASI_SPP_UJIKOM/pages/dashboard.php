<?php
$lunas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tabel_cek_pembayaran WHERE status_pembayaran='Sudah Lunas'"));
$belum = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tabel_cek_pembayaran WHERE status_pembayaran='Belum Lunas'"));
?>
<h1 class="page-title">Dashboard</h1>
<div class="cards">
    <div class="card"><b>Siswa Yang Sudah Lunas</b><h2><?= $lunas ?> Siswa</h2></div>
    <div class="card"><b>Siswa Yang Belum Lunas</b><h2><?= $belum ?> Siswa</h2></div>
</div>
<div class="hero">
    <h1>APLIKASI PEMBAYARAN<br>SPP SEKOLAH</h1>
    <p>Website pengelolaan pembayaran SPP siswa berbasis PHP Native.</p>
    <div class="hero-icon">🎓 💰 📚</div>
</div>
