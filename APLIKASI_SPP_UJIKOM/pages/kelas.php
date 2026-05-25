<?php
$edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $qedit = mysqli_query($koneksi, "SELECT * FROM tabel_kelas WHERE id_kelas='$id'");
    $edit = mysqli_fetch_assoc($qedit);
}

if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO tabel_kelas (id_kelas,nama_kelas,kompetensi_keahlian) VALUES ('$_POST[id_kelas]','$_POST[nama_kelas]','$_POST[kompetensi_keahlian]')";
    $proses = mysqli_query($koneksi, $sql);

    if ($proses) {
        echo "<script>alert('Data berhasil ditambahkan'); location.href='index.php?page=kelas';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan: " . mysqli_error($koneksi) . "'); location.href='index.php?page=kelas';</script>";
    }
    exit;
}

if (isset($_POST['update'])) {
    $old_id = mysqli_real_escape_string($koneksi, $_POST['old_id']);
    $old_nama_kelas = mysqli_real_escape_string($koneksi, $_POST['old_nama_kelas']);
    $sql = "UPDATE tabel_kelas SET id_kelas='$_POST[id_kelas]',nama_kelas='$_POST[nama_kelas]',kompetensi_keahlian='$_POST[kompetensi_keahlian]' WHERE id_kelas='$old_id'";

    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=0");
    mysqli_query($koneksi, "UPDATE tabel_siswa SET id_kelas='$_POST[id_kelas]', nama_kelas='$_POST[nama_kelas]' WHERE id_kelas='$old_id' OR nama_kelas='$old_nama_kelas'");
    $proses = mysqli_query($koneksi, $sql);
    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=1");

    if ($proses) {
        echo "<script>alert('Data berhasil diupdate'); location.href='index.php?page=kelas';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate: " . mysqli_error($koneksi) . "'); location.href='index.php?page=kelas&edit=' + encodeURIComponent('$old_id');</script>";
    }
    exit;
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $proses = mysqli_query($koneksi, "DELETE FROM tabel_kelas WHERE id_kelas='$id'");

    if ($proses) {
        echo "<script>alert('Data berhasil dihapus'); location.href='index.php?page=kelas';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus, kemungkinan data masih memiliki relasi'); location.href='index.php?page=kelas';</script>";
    }
    exit;
}
?>

<h1 class="page-title">Data Kelas</h1>

<div class="box">
    <h3><?= $edit ? 'Edit Data' : 'Tambah Data' ?></h3>
    <form method="post" class="form-grid">
        <?php if($edit): ?>
        <input type="hidden" name="old_id" value="<?= htmlspecialchars($edit['id_kelas']) ?>">
        <input type="hidden" name="old_nama_kelas" value="<?= htmlspecialchars($edit['nama_kelas']) ?>">
        <input type="text" name="id_kelas" placeholder="id_kelas" value="<?= htmlspecialchars($edit['id_kelas']) ?>" required>
        <input type="text" name="nama_kelas" placeholder="nama_kelas" value="<?= htmlspecialchars($edit['nama_kelas']) ?>" required>
        <input type="text" name="kompetensi_keahlian" placeholder="kompetensi_keahlian" value="<?= htmlspecialchars($edit['kompetensi_keahlian']) ?>" required>
        <button name="update">Update</button>
        <a class="btn-secondary" href="index.php?page=kelas">Batal</a>
        <?php else: ?>
        <input type="text" name="id_kelas" placeholder="id_kelas" required>
        <input type="text" name="nama_kelas" placeholder="nama_kelas" required>
        <input type="text" name="kompetensi_keahlian" placeholder="kompetensi_keahlian" required>
        <button name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <tr><th>id_kelas</th><th>nama_kelas</th><th>kompetensi_keahlian</th><th>Aksi</th></tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM tabel_kelas");
    while($row = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= htmlspecialchars($row['id_kelas']) ?></td>
        <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
        <td><?= htmlspecialchars($row['kompetensi_keahlian']) ?></td>
        <td>
            <a href="index.php?page=kelas&edit=<?= urlencode($row['id_kelas']) ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?page=kelas&hapus=<?= urlencode($row['id_kelas']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
