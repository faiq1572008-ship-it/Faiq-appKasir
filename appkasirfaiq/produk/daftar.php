<?php 
include "../koneksi.php";

if(isset($_POST['update_stock'])){
    foreach($_POST['stok'] as $id => $s){
        $s = (int)$s;
        $koneksi->query("UPDATE produk SET Stok=$s WHERE ProdukID=".(int)$id);
    }
    header("Location: daftar.php");
    exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Daftar Produk</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php">Kasir</a><a href="daftar.php" class="active">Manajemen Stok</a><a href="../pelanggan/daftar.php">Pelanggan</a><a href="logout.php" style="background:#ff6b6b">Logout</a></div></div>
<div class="container">
<h3>Daftar Produk</h3>
<a href="tambah.php" class="btn">Tambah Produk Baru</a>
<form method="POST">
<table class="table">
<tr>
    <th>Nama Produk</th>
    <th>Stok Saat Ini</th>
    <th>Ubah Stok</th>
    <th>Aksi</th>
</tr>

<?php
$res = $koneksi->query("SELECT * FROM produk WHERE Status = 1");
while($r=$res->fetch_assoc()){
   echo "<tr>";
echo "<td>{$r['NamaProduk']}</td>";
echo "<td>{$r['Stok']}</td>";
echo "<td><input class='input' style='width:100px' name='stok[{$r['ProdukID']}]' value='{$r['Stok']}'></td>";

echo "<td>
        <a class='btn btn-edit' href='edit.php?id={$r['ProdukID']}'>Edit</a>
        <a class='btn btn-delete' href='hapus.php?id={$r['ProdukID']}'
           onclick='return confirm(\"Yakin ingin menghapus produk ini?\")'>
           Delete
        </a>
      </td>";

echo "</tr>";

}
?>
</table>
<br>
<button class="btn" name="update_stock" type="submit">Simpan Perubahan Stok</button>
</form>
</div>
</body></html>
