<?php
include "../koneksi.php";  // pastikan path benar

$id = $_GET['id'];

// gunakan $koneksi (bukan $conn)
$q = mysqli_query($koneksi, "SELECT * FROM produk WHERE ProdukID = $id");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form method="POST">
    Nama Produk:<br>
    <input type="text" name="nama" value="<?php echo $data['NamaProduk']; ?>"><br><br>

    Harga:<br>
    <input type="number" name="harga" value="<?php echo $data['Harga']; ?>"><br><br>

    Stok:<br>
    <input type="number" name="stok" value="<?php echo $data['Stok']; ?>"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE produk SET 
        NamaProduk='$nama',
        Harga='$harga',
        Stok='$stok'
    WHERE ProdukID=$id");

    header("Location: daftar.php");
}
?>

</body>
</html>
