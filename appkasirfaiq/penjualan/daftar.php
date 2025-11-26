<?php 
include "../koneksi.php";
$res = $koneksi->query("SELECT p.*, pel.NamaPelanggan FROM penjualan p LEFT JOIN pelanggan pel ON p.PelangganID=pel.PelangganID ORDER BY p.PenjualanID DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Daftar Penjualan</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php">Kasir</a><a href="../produk/daftar.php">Manajemen Stok</a><a href="../pelanggan/daftar.php">Pelanggan</a></div></div>
<div class="container">
<h3>Daftar Penjualan</h3>
<table class="table">
<tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Aksi</th></tr>
<?php while($r = $res->fetch_assoc()){
    echo "<tr>";
    echo "<td>{$r['PenjualanID']}</td>";
    echo "<td>{$r['TanggalPenjualan']}</td>";
    echo "<td>".($r['NamaPelanggan'] ?: 'Umum')."</td>";
    echo "<td>Rp ".number_format($r['TotalHarga'],0,',','.')."</td>";
    echo "<td><a class='btn' href='selesai.php?id={$r['PenjualanID']}'>Detil</a></td>";
    echo "</tr>";
} ?>
</table>
</div>
</body></html>
