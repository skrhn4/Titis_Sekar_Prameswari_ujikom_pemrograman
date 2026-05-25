<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_spp_ujikom");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
