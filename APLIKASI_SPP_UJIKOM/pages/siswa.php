<?php
$edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $qedit = mysqli_query($koneksi, "SELECT * FROM tabel_siswa WHERE nisn='$id'");
    $edit = mysqli_fetch_assoc($qedit);
}

if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO tabel_siswa (nisn,nis,nama,id_kelas,nama_kelas,alamat,no_telp,id_spp) VALUES ('$_POST[nisn]','$_POST[nis]','$_POST[nama]','$_POST[id_kelas]','$_POST[nama_kelas]','$_POST[alamat]','$_POST[no_telp]','$_POST[id_spp]')";
    $proses = mysqli_query($koneksi, $sql);

    if ($proses) {
        echo "<script>alert('Data berhasil ditambahkan'); location.href='index.php?page=siswa';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan: " . mysqli_error($koneksi) . "'); location.href='index.php?page=siswa';</script>";
    }
    exit;
}

if (isset($_POST['update'])) {
    $old_id = mysqli_real_escape_string($koneksi, $_POST['old_id']);
    
    $sql = "UPDATE tabel_siswa SET nisn='$_POST[nisn]',nis='$_POST[nis]',nama='$_POST[nama]',id_kelas='$_POST[id_kelas]',nama_kelas='$_POST[nama_kelas]',alamat='$_POST[alamat]',no_telp='$_POST[no_telp]',id_spp='$_POST[id_spp]' WHERE nisn='$old_id'";

    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=0");
    mysqli_query($koneksi, "UPDATE tabel_pembayaran SET nisn='$_POST[nisn]' WHERE nisn='$old_id'");
    mysqli_query($koneksi, "UPDATE tabel_cek_pembayaran SET nisn='$_POST[nisn]', nama='$_POST[nama]', no_telp='$_POST[no_telp]' WHERE nisn='$old_id'");
    $proses = mysqli_query($koneksi, $sql);
    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=1");

    if ($proses) {
        echo "<script>alert('Data berhasil diupdate'); location.href='index.php?page=siswa';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate: " . mysqli_error($koneksi) . "'); location.href='index.php?page=siswa&edit=' + encodeURIComponent('$old_id');</script>";
    }
    exit;
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $proses = mysqli_query($koneksi, "DELETE FROM tabel_siswa WHERE nisn='$id'");

    if ($proses) {
        echo "<script>alert('Data berhasil dihapus'); location.href='index.php?page=siswa';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus, kemungkinan data masih memiliki relasi'); location.href='index.php?page=siswa';</script>";
    }
    exit;
}
?>

<h1 class="page-title">Data Siswa</h1>

<div class="box">
    <h3><?= $edit ? 'Edit Data' : 'Tambah Data' ?></h3>
    <form method="post" class="form-grid">
        <?php if($edit): ?>
        <input type="hidden" name="old_id" value="<?= htmlspecialchars($edit['nisn']) ?>">
        
        <input type="text" name="nisn" placeholder="nisn" value="<?= htmlspecialchars($edit['nisn']) ?>" required>
        <input type="text" name="nis" placeholder="nis" value="<?= htmlspecialchars($edit['nis']) ?>" required>
        <input type="text" name="nama" placeholder="nama" value="<?= htmlspecialchars($edit['nama']) ?>" required>
        <input type="text" name="id_kelas" placeholder="id_kelas" value="<?= htmlspecialchars($edit['id_kelas']) ?>" required>
        <input type="text" name="nama_kelas" placeholder="nama_kelas" value="<?= htmlspecialchars($edit['nama_kelas']) ?>" required>
        <input type="text" name="alamat" placeholder="alamat" value="<?= htmlspecialchars($edit['alamat']) ?>" required>
        <input type="text" name="no_telp" placeholder="no_telp" value="<?= htmlspecialchars($edit['no_telp']) ?>" required>
        <input type="text" name="id_spp" placeholder="id_spp" value="<?= htmlspecialchars($edit['id_spp']) ?>" required>
        <button name="update">Update</button>
        <a class="btn-secondary" href="index.php?page=siswa">Batal</a>
        <?php else: ?>
        <input type="text" name="nisn" placeholder="nisn" required>
        <input type="text" name="nis" placeholder="nis" required>
        <input type="text" name="nama" placeholder="nama" required>
        <input type="text" name="id_kelas" placeholder="id_kelas" required>
        <input type="text" name="nama_kelas" placeholder="nama_kelas" required>
        <input type="text" name="alamat" placeholder="alamat" required>
        <input type="text" name="no_telp" placeholder="no_telp" required>
        <input type="text" name="id_spp" placeholder="id_spp" required>
        <button name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <tr><th>nisn</th><th>nis</th><th>nama</th><th>id_kelas</th><th>nama_kelas</th><th>alamat</th><th>no_telp</th><th>id_spp</th><th>Aksi</th></tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
    while($row = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= htmlspecialchars($row['nisn']) ?></td>
        <td><?= htmlspecialchars($row['nis']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['id_kelas']) ?></td>
        <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
        <td><?= htmlspecialchars($row['alamat']) ?></td>
        <td><?= htmlspecialchars($row['no_telp']) ?></td>
        <td><?= htmlspecialchars($row['id_spp']) ?></td>
        <td>
            <a href="index.php?page=siswa&edit=<?= urlencode($row['nisn']) ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?page=siswa&hapus=<?= urlencode($row['nisn']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
