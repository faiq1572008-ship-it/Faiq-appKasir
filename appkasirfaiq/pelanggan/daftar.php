<?php 
include "../koneksi.php";

if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $koneksi->query("DELETE FROM pelanggan WHERE PelangganID=$id");
    header("Location: daftar.php");
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Daftar Pelanggan</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php">Kasir</a><a href="../produk/daftar.php">Manajemen Stok</a><a href="daftar.php" class="active">Pelanggan</a><a href="logout.php" style="background:#ff6b6b">Logout</a>
</div></div>
<div class="container">
<h3>Tambah Pelanggan Baru</h3>
<a href="tambah.php" class="btn">Tambah Pelanggan</a>

<h3>Daftar Pelanggan</h3>
<table class="table">
<tr><th>Nama</th><th>Alamat</th><th>Nomor Telepon</th><th>Aksi</th></tr>
<?php
$res = $koneksi->query("SELECT * FROM pelanggan");
while($r = $res->fetch_assoc()){
    echo "<tr>";
    echo "<td>{$r['NamaPelanggan']}</td>";
    echo "<td>{$r['Alamat']}</td>";
    echo "<td>{$r['NomorTelepon']}</td>";
    echo "<td><a href='?hapus={$r['PelangganID']}' onclick='return confirm(\"Hapus?\")' class='btn' style='background:#ff6b6b'>Hapus</a></td>";
    echo "</tr>";
}
?>
</table>
</div>
</body></html>
