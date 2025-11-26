<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'appkasir';

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_errno) {
    die("Koneksi gagal: ".$koneksi->connect_error);
}
mysqli_set_charset($koneksi, "utf8");
?>
