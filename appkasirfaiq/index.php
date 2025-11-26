<?php 
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Aplikasi Kasir</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="header">
        <div class="brand">
            <img src="" alt="" style="width:28px;height:28px;background:#fff;border-radius:6px">
            <div>Aplikasi Kasir</div>
        </div>
        <div>
            <a href="index.php" class="active">Kasir</a>
            <a href="produk/daftar.php">Manajemen Stok</a>
            <a href="pelanggan/daftar.php">Pelanggan</a>
            <a href="logout.php" style="background:#ff6b6b">Logout</a>

        </div>
    </div>

    <div class="container">
        <?php
        // show quick overview
        $p = $koneksi->query("SELECT COUNT(*) as c FROM produk WHERE Status = 1")->fetch_assoc()['c'];
        $pel = $koneksi->query("SELECT COUNT(*) as c FROM pelanggan")->fetch_assoc()['c'];
        $jual = $koneksi->query("SELECT COUNT(*) as c FROM penjualan")->fetch_assoc()['c'];
        ?>
        <div style="display:flex;gap:14px;margin-bottom:14px">
            <div class="card" style="flex:1">
                <h3>Produk</h3>
                <div class="small">Total produk: <strong><?php echo $p; ?></strong></div>
            </div>
            <div class="card" style="flex:1">
                <h3>Pelanggan</h3>
                <div class="small">Total pelanggan: <strong><?php echo $pel; ?></strong></div>
            </div>
            <div class="card" style="flex:1">
                <h3>Penjualan</h3>
                <div class="small">Total transaksi: <strong><?php echo $jual; ?></strong></div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:14px">
            <div>
                <h3>Daftar Produk</h3>
                <div class="card-row">
                    <?php
                    $res = $koneksi->query("SELECT * FROM produk WHERE Status = 1");
                    while($row = $res->fetch_assoc()){
                        echo '<div class="card">';
                        echo '<h4>'.$row['NamaProduk'].'</h4>';
                        echo '<div class="small">Harga: Rp '.number_format($row['Harga'],0,',','.').'</div>';
                        echo '<div class="small">Stok: '.$row['Stok'].'</div>';
                        echo '<div style="margin-top:10px"><a href="penjualan/buat.php?add='.$row['ProdukID'].'" class="btn">Tambah</a></div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

            <div class="sidebar">
                <h4>Pilih Pelanggan</h4>
                <form method="POST" action="penjualan/buat.php">
                    <select name="pelanggan" class="input" style="width:100%;margin-bottom:10px">
                        <option value="">-- Pelanggan Umum --</option>
                        <?php $p = $koneksi->query("SELECT * FROM pelanggan");
                        while($r=$p->fetch_assoc()){
                            echo "<option value='{$r['PelangganID']}'>{$r['NamaPelanggan']}</option>";
                        } ?>
                    </select>
                    <button type="submit" class="btn">Buka Keranjang Baru</button>
                </form>

                <hr>
                <h4>Keranjang</h4>
                <div class="small">Untuk melihat keranjang lengkap, buka <a href="penjualan/buat.php">Halaman Kasir</a>.</div>
            </div>
        </div>

    </div>

    <script src="assets/app.js"></script>
</body>
</html>
