<?php
session_start();
include "../koneksi.php";

if(!isset($_GET['id'])){
    die("ID transaksi tidak ditemukan.");
}

$id = intval($_GET['id']);

// ambil data transaksi
$penjualan = $koneksi->query("
    SELECT p.*, c.NamaPelanggan 
    FROM penjualan p 
    LEFT JOIN pelanggan c ON p.PelangganID = c.PelangganID
    WHERE p.PenjualanID = $id
")->fetch_assoc();

// ambil detail item
$detail = $koneksi->query("
    SELECT d.*, pr.NamaProduk 
    FROM detailpenjualan d
    JOIN produk pr ON pr.ProdukID = d.ProdukID
    WHERE d.PenjualanID = $id
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Struk Thermal</title>

<style>
    body {
        font-family: 'Courier New', monospace;
        background: #f5f5f5;
        padding: 10px;
    }

    .struk {
        width: 270px; /* ukuran struk thermal 58mm */
        background: #fff;
        padding: 10px;
        margin: auto;
        border: 1px solid #ddd;
        font-size: 12px;
    }

    .center { text-align:center; }
    .bold { font-weight:bold; }
    .line { border-top:1px dashed #000; margin:6px 0; }

    table { width:100%; font-size:12px; }
    td { vertical-align:top; }

    @media print {
        body { background:#fff; }
        .print-btn { display:none; }
        .struk { border:none; width: 270px; }
    }
</style>

</head>
<body>

<div class="struk">

    <div class="center bold" style="font-size:14px;">TOKO ANDA</div>
    <div class="center" style="margin-bottom:6px;">Jl. Contoh No. 123</div>

    <div>No: <strong><?= $penjualan['PenjualanID'] ?></strong></div>
    <div>Tgl: <?= $penjualan['TanggalPenjualan'] ?></div>
    <div>Pelanggan: <?= $penjualan['NamaPelanggan'] ?? 'Umum' ?></div>

    <div class="line"></div>

    <table>
        <?php while($d = $detail->fetch_assoc()): ?>
        <tr>
            <td colspan="3"><?= $d['NamaProduk'] ?></td>
        </tr>
        <tr>
            <td><?= $d['JumlahProduk'] ?> x Rp <?= number_format($d['Subtotal'] / $d['JumlahProduk'],0,',','.') ?></td>
            <td></td>
            <td style="text-align:right">Rp <?= number_format($d['Subtotal'],0,',','.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="bold">TOTAL</td>
            <td style="text-align:right" class="bold">
                Rp <?= number_format($penjualan['TotalHarga'],0,',','.') ?>
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center">Terima Kasih</div>
    <div class="center">Semoga Hari Anda Menyenangkan</div>

</div>

<div class="print-btn" style="text-align:center;margin-top:10px">
    <button onclick="window.print()" 
            style="padding:8px 14px;border:none;background:#222;color:#fff;border-radius:5px">
        Print Struk Thermal
    </button>
</div>

</body>
</html>
