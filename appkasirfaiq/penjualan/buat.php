<?php
session_start();
include "../koneksi.php";
// === ADD FROM INDEX.PHP VIA GET ===
if (isset($_GET['add'])) {
    $prodId = (int)$_GET['add'];

    // Ambil produk
    $row = $koneksi->query("SELECT * FROM produk WHERE ProdukID=$prodId AND Status=1")->fetch_assoc();

    if ($row) {
        $found = false;
        foreach ($_SESSION['cart'] as &$it) {
            if ($it['id'] == $prodId) {
                $it['jumlah']++;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $prodId,
                'nama' => $row['NamaProduk'],
                'harga' => $row['Harga'],
                'jumlah' => 1
            ];
        }
    }

    header("Location: buat.php");
    exit;
}


// init cart
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// actions: add_to_cart, update_cart, remove_cart, clear_cart, checkout
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $act = $_POST['action'] ?? null;

    if($act === 'add_to_cart' || isset($_POST['produk']) && !isset($_POST['action'])){
        // from index addToCart or form
        $prodId = (int)($_POST['produk'] ?? 0);
        $qty = isset($_POST['jumlah']) ? max(1,(int)$_POST['jumlah']) : 1;
        $row = $koneksi->query("SELECT * FROM produk WHERE ProdukID=$prodId")->fetch_assoc();
        if($row){
            // check stock
            $found=false;
            foreach($_SESSION['cart'] as &$it){
                if($it['id']==$prodId){ $it['jumlah'] += $qty; $found=true; break; }
            }
            if(!$found){
                $_SESSION['cart'][] = ['id'=>$prodId,'nama'=>$row['NamaProduk'],'harga'=>$row['Harga'],'jumlah'=>$qty];
            }
        }
        header("Location: buat.php");
        exit;
    }

    if($act === 'update_cart'){
        $index = (int)$_POST['index'];
        $jumlah = max(1,(int)$_POST['jumlah']);
        if(isset($_SESSION['cart'][$index])) $_SESSION['cart'][$index]['jumlah'] = $jumlah;
        header("Location: buat.php");
        exit;
    }

    if($act === 'remove_cart'){
        $index = (int)$_POST['index'];
        if(isset($_SESSION['cart'][$index])) { array_splice($_SESSION['cart'],$index,1); }
        header("Location: buat.php");
        exit;
    }

    if($act === 'clear_cart'){
        $_SESSION['cart'] = [];
        header("Location: buat.php");
        exit;
    }

    if($act === 'checkout'){
        // finalize transaction
        $pelanggan = isset($_POST['pelanggan']) && $_POST['pelanggan']!=='' ? (int)$_POST['pelanggan'] : null;
        $total = 0;
        foreach($_SESSION['cart'] as $it) $total += $it['harga'] * $it['jumlah'];

        if(count($_SESSION['cart'])==0){
            $_SESSION['error'] = "Keranjang kosong.";
            header("Location: buat.php");
            exit;
        }

        $stmt = $koneksi->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (CURDATE(), ?, ?)");
        $stmt->bind_param("di",$total, $pelanggan);
        $stmt->execute();
        $penjualanID = $stmt->insert_id;
        $stmt->close();

        foreach($_SESSION['cart'] as $it){
            $pid = (int)$it['id'];
            $jumlah = (int)$it['jumlah'];
            $subtotal = $it['harga'] * $jumlah;
            $koneksi->query("INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES ($penjualanID, $pid, $jumlah, $subtotal)");
            // kurangi stok
            $koneksi->query("UPDATE produk SET Stok = Stok - $jumlah WHERE ProdukID=$pid");
        }

        $_SESSION['cart'] = [];
        $_SESSION['success'] = "Transaksi selesai. ID: $penjualanID";
        header("Location: selesai.php?id=".$penjualanID);
        exit;
    }
}

// load customers for selection
$customers = $koneksi->query("SELECT * FROM pelanggan");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Kasir</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="header"><div class="brand">Aplikasi Kasir</div><div><a href="../index.php" class="active">Kasir</a><a href="../produk/daftar.php">Manajemen Stok</a><a href="../pelanggan/daftar.php">Pelanggan</a><a href="logout.php" style="background:#ff6b6b">Logout</a></div></div>

<div class="container">
<h3>Kasir / Transaksi</h3>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:14px">
    <div>
        <div class="card">
            <h4>Produk</h4>
            <div class="card-row">
                <?php
                $res = $koneksi->query("SELECT * FROM produk WHERE Status = 1");
                while($r=$res->fetch_assoc()){
                    echo '<div class="card">';
                    echo '<h4>'.$r['NamaProduk'].'</h4>';
                    echo '<div class="small">Rp '.number_format($r['Harga'],0,',','.').'</div>';
                    echo '<div class="small">Stok: '.$r['Stok'].'</div>';
                    echo '<div style="margin-top:10px"><button class="btn" onclick="addToCart('.$r['ProdukID'].',\''.htmlspecialchars($r['NamaProduk'],ENT_QUOTES).'\','.$r['Harga'].')">Tambah</button></div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <h4>Pilih Pelanggan</h4>
        <form method="POST">
            <input type="hidden" name="action" value="noop">
            <select name="pelanggan" class="input" formtarget="">
                <option value="">-- Pelanggan Umum --</option>
                <?php while($c=$customers->fetch_assoc()){
                    echo "<option value='{$c['PelangganID']}'>{$c['NamaPelanggan']}</option>";
                } ?>
            </select>
        </form>

        <hr>
        <h4>Keranjang</h4>
        <?php if(!empty($_SESSION['success'])){ echo '<div class="alert">'.$_SESSION['success'].'</div>'; unset($_SESSION['success']); } ?>
        <?php if(!empty($_SESSION['error'])){ echo '<div class="alert" style="background:#fde2e2">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>

        <form method="POST" action="buat.php">
            <input type="hidden" name="action" value="update_cart">
        <table class="table">
            <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
            <?php
            $total = 0;
            foreach($_SESSION['cart'] as $i => $it){
                $sub = $it['harga'] * $it['jumlah'];
                $total += $sub;
                echo "<tr>";
                echo "<td>{$it['nama']}</td>";
                echo "<td><input class='input' style='width:60px' onchange='updateQty($i,this.value)' value='{$it['jumlah']}'></td>";
                echo "<td>Rp ".number_format($sub,0,',','.')."</td>";
                echo "<td>
        <form method='POST' action='buat.php' style='margin:0'>
            <input type='hidden' name='action' value='remove_cart'>
            <input type='hidden' name='index' value='$i'>
            <button class='btn' type='submit' style='background:#ff6b6b'>Hapus</button>
        </form>
      </td>";

                echo "</tr>";
            }
            ?>
            <tr><td colspan="2"><strong>Total</strong></td><td colspan="2"><strong>Rp <?php echo number_format($total,0,',','.'); ?></strong></td></tr>
        </table>

        <div style="margin-top:10px">
            <form method="POST" style="display:flex;gap:6px">
                <input type="hidden" name="action" value="checkout">
                <select name="pelanggan" class="input">
                    <option value="">-- Pelanggan Umum --</option>
                    <?php
                    $cus = $koneksi->query("SELECT * FROM pelanggan");
                    while($c = $cus->fetch_assoc()) echo "<option value='{$c['PelangganID']}'>{$c['NamaPelanggan']}</option>";
                    ?>
                </select>
                <button class="btn" type="submit">Bayar</button>
            </form>
            <form method="POST" style="margin-top:8px">
                <input type="hidden" name="action" value="clear_cart">
                <button class="btn" type="submit" style="background:#ff6b6b">Kosongkan Keranjang</button>
            </form>
        </div>
    </div>
</div>

</div>

<script src="../assets/app.js"></script>
</body>
</html>
