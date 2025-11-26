<?php 
include "../koneksi.php";
if($_POST){
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telp = $koneksi->real_escape_string($_POST['telp']);
    $koneksi->query("INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES ('$nama','$alamat','$telp')");
    header("Location: daftar.php");
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tambah Pelanggan</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php">Kasir</a><a href="../produk/daftar.php">Manajemen Stok</a><a href="daftar.php" class="active">Pelanggan</a></div></div>
<div class="container">
<h3>Tambah Pelanggan Baru</h3>
<form method="POST">
<div class="form-row">
<input class="input" name="nama" placeholder="Nama Pelanggan" required>
<input class="input" name="alamat" placeholder="Alamat">
<input class="input" name="telp" placeholder="Nomor Telepon">
<button class="btn" type="submit">Tambah Pelanggan</button>
</div>
</form>
</div>
</body></html>
