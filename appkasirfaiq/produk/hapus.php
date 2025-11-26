<?php
require_once __DIR__ . "/../koneksi.php";

if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan.");
}

$id = intval($_GET['id']);

// tidak delete, tapi set status = 0
$query = $koneksi->query("UPDATE produk SET Status = 0 WHERE ProdukID = $id");

if ($query) {
    header("Location: daftar.php");
    exit;
} else {
    echo "Gagal menghapus data: " . $koneksi->error;
}
?>
