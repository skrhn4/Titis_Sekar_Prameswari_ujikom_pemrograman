<?php
$keyword = $_GET['nisn'] ?? '';
$hasil = null;

if ($keyword != '') {
    $keyword_safe = mysqli_real_escape_string($koneksi, $keyword);
    $hasil = mysqli_query($koneksi, "
        SELECT c.*, s.nis, s.id_kelas, s.nama_kelas, s.alamat, s.id_spp
        FROM tabel_cek_pembayaran c
        LEFT JOIN tabel_siswa s ON c.nisn = s.nisn
        WHERE c.nisn LIKE '%$keyword_safe%' OR c.nama LIKE '%$keyword_safe%'
        ORDER BY c.nama ASC
    ");
}

$lunas = mysqli_query($koneksi, "
    SELECT * FROM tabel_cek_pembayaran
    WHERE status_pembayaran='Sudah Lunas'
    ORDER BY nama ASC
");

$belum = mysqli_query($koneksi, "
    SELECT * FROM tabel_cek_pembayaran
    WHERE status_pembayaran='Belum Lunas'
    ORDER BY nama ASC
");
?>

<h1 class="page-title">Cek Pembayaran</h1>

<div class="cek-grid">
    <div class="box">
        <h3>Cari NISN dengan memasukkan Namamu</h3>

        <form method="get" class="cek-search">
            <input type="hidden" name="page" value="cek_pembayaran">
            <input type="text" name="nisn" placeholder="Cari NISN atau nama siswa" value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit">🔍</button>
            <a class="btn-refresh" href="index.php?page=cek_pembayaran">↻</a>
        </form>

        <h3>Cek Pembayaran Menggunakan NISNmu</h3>

        <form method="get" class="cek-search-full">
            <input type="hidden" name="page" value="cek_pembayaran">
            <input type="text" name="nisn" placeholder="Masukkan NISN">
            <button type="submit">CEK PEMBAYARAN</button>
        </form>
    </div>

    <div class="box">
        <h3 class="center-text">Data Hasil Pencarian</h3>

        <table>
            <tr>
                <th>NISN</th>
                <th>Nama</th>
                <th>Status</th>
                <th>No Telp</th>
            </tr>

            <?php if($keyword != '' && $hasil && mysqli_num_rows($hasil) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nisn']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
                    <td><?= htmlspecialchars($row['no_telp']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">
                        <?= $keyword == '' ? 'Masukkan NISN atau nama siswa untuk mencari data.' : 'Data tidak ditemukan.' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="table-row">
    <div>
        <h2 class="center-text">😊 Siswa Yang Sudah Lunas</h2>

        <table>
            <tr>
                <th>NISN</th>
                <th>Tgl Terakhir</th>
                <th>Tgl Sekarang</th>
                <th>Status</th>
                <th>Jumlah Bulan</th>
                <th>Nama</th>
                <th>No Telp</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($lunas)): ?>
            <tr>
                <td><?= htmlspecialchars($row['nisn']) ?></td>
                <td><?= htmlspecialchars($row['tgl_terakhir_bayar']) ?></td>
                <td><?= htmlspecialchars($row['tgl_sekarang']) ?></td>
                <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_bulan']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['no_telp']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div>
        <h2 class="center-text">😰 Siswa Yang Belum Lunas</h2>

        <table>
            <tr>
                <th>NISN</th>
                <th>Tgl Terakhir</th>
                <th>Tgl Sekarang</th>
                <th>Status</th>
                <th>Jumlah Bulan</th>
                <th>Nama</th>
                <th>No Telp</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($belum)): ?>
            <tr>
                <td><?= htmlspecialchars($row['nisn']) ?></td>
                <td><?= htmlspecialchars($row['tgl_terakhir_bayar']) ?></td>
                <td><?= htmlspecialchars($row['tgl_sekarang']) ?></td>
                <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_bulan']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['no_telp']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
