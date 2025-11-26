<?php 
include "../koneksi.php"; 
if($_POST){
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $harga = (float)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $koneksi->query("INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$nama',$harga,$stok)");
    header("Location: daftar.php");
    exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Tambah Produk</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php">Kasir</a><a href="daftar.php" class="active">Manajemen Stok</a><a href="../pelanggan/daftar.php">Pelanggan</a></div></div>
<div class="container">

<h3>Tambah Produk Baru</h3>
<form method="POST">
    <div class="form-row">
        <input class="input" name="nama" placeholder="Nama Produk" required>
        <input class="input" name="harga" placeholder="Harga" type="number" step="0.01" required>
        <input class="input" name="stok" placeholder="Stok" type="number" required>
        <button class="btn" type="submit">Tambah Produk</button>
    </div>
</form>
</div>
</body></html>
