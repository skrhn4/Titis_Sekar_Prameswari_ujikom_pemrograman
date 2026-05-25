<?php
$edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $qedit = mysqli_query($koneksi, "SELECT * FROM tabel_petugas WHERE id_petugas='$id'");
    $edit = mysqli_fetch_assoc($qedit);
}

if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO tabel_petugas (id_petugas,username,password,nama_petugas,level) VALUES ('$_POST[id_petugas]','$_POST[username]','$_POST[password]','$_POST[nama_petugas]','$_POST[level]')";
    $proses = mysqli_query($koneksi, $sql);

    if ($proses) {
        echo "<script>alert('Data berhasil ditambahkan'); location.href='index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan: " . mysqli_error($koneksi) . "'); location.href='index.php?page=petugas';</script>";
    }
    exit;
}

if (isset($_POST['update'])) {
    $old_id = mysqli_real_escape_string($koneksi, $_POST['old_id']);
    
    $sql = "UPDATE tabel_petugas SET id_petugas='$_POST[id_petugas]',username='$_POST[username]',password='$_POST[password]',nama_petugas='$_POST[nama_petugas]',level='$_POST[level]' WHERE id_petugas='$old_id'";

    $proses = mysqli_query($koneksi, $sql);

    if ($proses) {
        echo "<script>alert('Data berhasil diupdate'); location.href='index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate: " . mysqli_error($koneksi) . "'); location.href='index.php?page=petugas&edit=' + encodeURIComponent('$old_id');</script>";
    }
    exit;
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $proses = mysqli_query($koneksi, "DELETE FROM tabel_petugas WHERE id_petugas='$id'");

    if ($proses) {
        echo "<script>alert('Data berhasil dihapus'); location.href='index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus, kemungkinan data masih memiliki relasi'); location.href='index.php?page=petugas';</script>";
    }
    exit;
}
?>

<h1 class="page-title">Data Petugas</h1>

<div class="box">
    <h3><?= $edit ? 'Edit Data' : 'Tambah Data' ?></h3>
    <form method="post" class="form-grid">
        <?php if($edit): ?>
        <input type="hidden" name="old_id" value="<?= htmlspecialchars($edit['id_petugas']) ?>">
        
        <input type="text" name="id_petugas" placeholder="id_petugas" value="<?= htmlspecialchars($edit['id_petugas']) ?>" required>
        <input type="text" name="username" placeholder="username" value="<?= htmlspecialchars($edit['username']) ?>" required>
        <input type="text" name="password" placeholder="password" value="<?= htmlspecialchars($edit['password']) ?>" required>
        <input type="text" name="nama_petugas" placeholder="nama_petugas" value="<?= htmlspecialchars($edit['nama_petugas']) ?>" required>
        <select name="level" required><option value="admin" <?= ($edit['level'] == "admin") ? "selected" : "" ?>>admin</option><option value="petugas" <?= ($edit['level'] == "petugas") ? "selected" : "" ?>>petugas</option><option value="siswa" <?= ($edit['level'] == "siswa") ? "selected" : "" ?>>siswa</option></select>
        <button name="update">Update</button>
        <a class="btn-secondary" href="index.php?page=petugas">Batal</a>
        <?php else: ?>
        <input type="text" name="id_petugas" placeholder="id_petugas" required>
        <input type="text" name="username" placeholder="username" required>
        <input type="text" name="password" placeholder="password" required>
        <input type="text" name="nama_petugas" placeholder="nama_petugas" required>
        <select name="level" required><option value="admin">admin</option><option value="petugas">petugas</option><option value="siswa">siswa</option></select>
        <button name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <tr><th>id_petugas</th><th>username</th><th>password</th><th>nama_petugas</th><th>level</th><th>Aksi</th></tr>
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM tabel_petugas");
    while($row = mysqli_fetch_assoc($data)):
    ?>
    <tr>
        <td><?= htmlspecialchars($row['id_petugas']) ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['password']) ?></td>
        <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
        <td><?= htmlspecialchars($row['level']) ?></td>
        <td>
            <a href="index.php?page=petugas&edit=<?= urlencode($row['id_petugas']) ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?page=petugas&hapus=<?= urlencode($row['id_petugas']) ?>">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
