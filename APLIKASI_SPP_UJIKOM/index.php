<?php
require_once "config/koneksi.php";
$page = $_GET['page'] ?? 'dashboard';
$allowed = ['dashboard','kelas','siswa','petugas','spp','pembayaran','cek_pembayaran','cetak'];

include "layouts/header.php";
include "layouts/sidebar.php";

if (in_array($page, $allowed)) {
    include "pages/$page.php";
} else {
    include "pages/dashboard.php";
}

include "layouts/footer.php";
?>
