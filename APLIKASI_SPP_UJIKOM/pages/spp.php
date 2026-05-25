<?php
$edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $qedit = mysqli_query($koneksi, "SELECT * FROM tabel_spp WHERE id_spp='$id'");
    $edit = mysqli_fetch_assoc($qedit);
}

if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO tabel_spp (id_spp,tahun,nominal) VALUES ('$_POST[id_spp]','$_POST[tahun]','$_POST[nominal]')";
    $proses = mysqli_query($koneksi, $sql);

    if ($proses) {
        echo "<script>alert('Data berhasil ditambahkan'); location.href='index.php?page=spp';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan: " . mysqli_error($koneksi) . "'); location.href='index.php?page=spp';</script>";
    }
    exit;
}

if (isset($_POST['update'])) {
    $old_id = mysqli_real_escape_string($koneksi, $_POST['old_id']);
    
    $sql = "UPDATE tabel_spp SET id_spp='$_POST[id_spp]',tahun='$_POST[tahun]',nominal='$_POST[nominal]' WHERE id_spp='$old_id'";

    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=0");
    mysqli_query($koneksi, "UPDATE tabel_siswa SET id_spp='$_POST[id_spp]' WHERE id_spp='$old_id'");
    mysqli_query($koneksi, "UPDATE tabel_pembayaran SET id_spp='$_POST[id_spp]' WHERE id_spp='$old_id'");
    $proses = mysqli_query($koneksi, $sql);
    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=1");

    if ($proses) {
        echo "<script>alert('Data berhasil diupdate'); location.href='index.php?page=spp';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate: " . mysqli_error($koneksi) . "'); location.href='index.php?page=spp&edit=' + encodeURIComponent('$old_id');</script>";
    }
    exit;
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $proses = mysqli_query($koneksi, "DELETE FROM tabel_spp WHERE id_spp='$id'");

    if ($proses) {
        echo "<script>alert('Data berhasil dihapus'); location.href='index.php?page=spp';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus, kemungkinan data masih memiliki relasi'); location.href='index.php?page=spp';</script>";
    }
    exit;
}
?>

<h1 class="page-title">Data SPP</h1>

<div class="box">
    <h3><?= $edit ? 'Edit Data' : 'Tambah Data' ?></h3>
    <form method="post" class="form-grid">
        <?php if($edit): ?>
        <input type="hidden" name="old_id" value="<?= htmlspecialchars($edit['id_spp']) ?>">
        
        <input type="text" name="id_spp" placeholder="id_spp" value="<?= htmlspecialchars($edit['id_spp']) ?>" required>
        <input type="text" name="tahun" placeholder="tahun" value="<?= htmlspecialchars($edit['tahun']) ?>" required>
        <input type="text" name="nominal" placeholder="nominal" value="<?= htmlspecialchars($edit['nominal']) ?>" required>
        <button name="update">Update</button>
        <a class="btn-secondary" href="index.php?page=spp">Batal</a>
        <?php else: ?>
        <input type="text" name="id_spp" placeholder="id_spp" required>
        <input type="text" name="tahun" placeholder="tahun" required>
        <input type="text" name="nominal" placeholder="nominal" required>
        <button name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <tr><th>id_spp</th><th>tahun</th><th>nominal</th><th>Aksi</th></tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM tabel_spp");
    while($row = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= htmlspecialchars($row['id_spp']) ?></td>
        <td><?= htmlspecialchars($row['tahun']) ?></td>
        <td><?= htmlspecialchars($row['nominal']) ?></td>
        <td>
            <a href="index.php?page=spp&edit=<?= urlencode($row['id_spp']) ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?page=spp&hapus=<?= urlencode($row['id_spp']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
