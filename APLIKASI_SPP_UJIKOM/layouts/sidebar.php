<div class="sidebar">
    <h3>Menu Admin</h3>
    <a class="<?= $current=='dashboard'?'active':'' ?>" href="index.php?page=dashboard">🏠 Dashboard</a>
    <a class="<?= $current=='kelas'?'active':'' ?>" href="index.php?page=kelas">🏫 Data Kelas</a>
    <a class="<?= $current=='siswa'?'active':'' ?>" href="index.php?page=siswa">👨‍🎓 Data Siswa</a>
    <a class="<?= $current=='cek_pembayaran'?'active':'' ?>" href="index.php?page=cek_pembayaran">🔍 Cek Pembayaran</a>
    <a class="<?= $current=='pembayaran'?'active':'' ?>" href="index.php?page=pembayaran">💳 Pembayaran</a>
    <a class="<?= $current=='spp'?'active':'' ?>" href="index.php?page=spp">📌 Data SPP</a>
    <a class="<?= $current=='petugas'?'active':'' ?>" href="index.php?page=petugas">👤 Data Petugas</a>
    <a href="logout.php">🚪 Logout</a>
</div>
<div class="content">
    <b>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_petugas'] ?? 'Administrator') ?></b>
