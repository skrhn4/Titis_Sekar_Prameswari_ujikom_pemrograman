<?php
$edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $qedit = mysqli_query($koneksi, "SELECT * FROM tabel_pembayaran WHERE id_pembayaran='$id'");
    $edit = mysqli_fetch_assoc($qedit);
}

if (isset($_POST['tambah'])) {
    mysqli_query($koneksi, "INSERT INTO tabel_pembayaran 
    (id_pembayaran,status,nisn,tgl_bayar,tgl_terakhir_bayar,batas_pembayaran,jumlah_bulan,id_spp,nominal_bayar,jumlah_bayar,kembalian)
    VALUES
    ('$_POST[id_pembayaran]','$_POST[status]','$_POST[nisn]','$_POST[tgl_bayar]','$_POST[tgl_terakhir_bayar]','$_POST[batas_pembayaran]','$_POST[jumlah_bulan]','$_POST[id_spp]','$_POST[nominal_bayar]','$_POST[jumlah_bayar]','$_POST[kembalian]')");
    echo "<script>alert('Proses pembayaran berhasil'); location.href='index.php?page=pembayaran';</script>";
}

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE tabel_pembayaran SET
        status='$_POST[status]',
        nisn='$_POST[nisn]',
        tgl_bayar='$_POST[tgl_bayar]',
        tgl_terakhir_bayar='$_POST[tgl_terakhir_bayar]',
        batas_pembayaran='$_POST[batas_pembayaran]',
        jumlah_bulan='$_POST[jumlah_bulan]',
        id_spp='$_POST[id_spp]',
        nominal_bayar='$_POST[nominal_bayar]',
        jumlah_bayar='$_POST[jumlah_bayar]',
        kembalian='$_POST[kembalian]'
        WHERE id_pembayaran='$_POST[old_id_pembayaran]'");
    echo "<script>alert('Proses pembayaran berhasil'); location.href='index.php?page=pembayaran';</script>";
}

if (isset($_GET['hapus'])) {
    mysqli_query($koneksi, "DELETE FROM tabel_pembayaran WHERE id_pembayaran='$_GET[hapus]'");
    echo "<script>alert('Proses pembayaran berhasil'); location.href='index.php?page=pembayaran';</script>";
}
?>
<h1 class="page-title">Pembayaran</h1>

<div class="box">
<h3><?= $edit ? 'Edit Pembayaran' : 'Tambah Pembayaran' ?></h3>
<form method="post" class="form-grid">
    <?php if($edit): ?><input type="hidden" name="old_id_pembayaran" value="<?= htmlspecialchars($edit['id_pembayaran']) ?>"><?php endif; ?>
    <input name="id_pembayaran" placeholder="ID Pembayaran" value="<?= htmlspecialchars($edit['id_pembayaran'] ?? '') ?>" required>
    <select name="status">
        <option value="Belum Lunas" <?= (($edit['status'] ?? '') == 'Belum Lunas') ? 'selected' : '' ?>>Belum Lunas</option>
        <option value="Sudah Lunas" <?= (($edit['status'] ?? '') == 'Sudah Lunas') ? 'selected' : '' ?>>Sudah Lunas</option>
    </select>
    <input name="nisn" placeholder="NISN" value="<?= htmlspecialchars($edit['nisn'] ?? '') ?>" required>
    <input type="date" name="tgl_bayar" value="<?= htmlspecialchars($edit['tgl_bayar'] ?? '') ?>" required>
    <input type="date" name="tgl_terakhir_bayar" value="<?= htmlspecialchars($edit['tgl_terakhir_bayar'] ?? '') ?>" required>
    <input type="date" name="batas_pembayaran" value="<?= htmlspecialchars($edit['batas_pembayaran'] ?? '') ?>" required>
    <input name="jumlah_bulan" placeholder="Jumlah Bulan" value="<?= htmlspecialchars($edit['jumlah_bulan'] ?? '') ?>" required>
    <input name="id_spp" placeholder="ID SPP" value="<?= htmlspecialchars($edit['id_spp'] ?? '') ?>" required>
    <input name="nominal_bayar" placeholder="Nominal Bayar" value="<?= htmlspecialchars($edit['nominal_bayar'] ?? '') ?>" required>
    <input name="jumlah_bayar" placeholder="Jumlah Bayar" value="<?= htmlspecialchars($edit['jumlah_bayar'] ?? '') ?>" required>
    <input name="kembalian" placeholder="Kembalian" value="<?= htmlspecialchars($edit['kembalian'] ?? '') ?>" required>

    <?php if($edit): ?>
        <button name="update">Update</button>
        <a class="btn-secondary" href="index.php?page=pembayaran">Batal</a>
    <?php else: ?>
        <button name="tambah">Tambah</button>
    <?php endif; ?>
</form>
</div>

<table>
<tr>
<th>ID</th><th>Status</th><th>NISN</th><th>Tgl Bayar</th><th>Jumlah Bayar</th><th>Aksi</th>
</tr>
<?php $data=mysqli_query($koneksi,"SELECT * FROM tabel_pembayaran"); while($row=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= htmlspecialchars($row['id_pembayaran']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td><?= htmlspecialchars($row['nisn']) ?></td>
<td><?= htmlspecialchars($row['tgl_bayar']) ?></td>
<td><?= htmlspecialchars($row['jumlah_bayar']) ?></td>
<td>
<a href="index.php?page=pembayaran&edit=<?= urlencode($row['id_pembayaran']) ?>">Edit</a> |
<a href="index.php?page=cetak&id=<?= urlencode($row['id_pembayaran']) ?>" target="_blank">Cetak</a> |
<a onclick="return confirm('Hapus data?')" href="index.php?page=pembayaran&hapus=<?= urlencode($row['id_pembayaran']) ?>">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
