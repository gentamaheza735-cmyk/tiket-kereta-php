<?php
$nama_pemesan   = $_POST['nama_pemesan'];
$hp             = $_POST['hp'];
$email          = $_POST['email'];
$nama_penumpang = $_POST['nama_penumpang'];
$nik            = $_POST['nik'];

$asal     = $_POST['asal'];
$tujuan   = $_POST['tujuan'];
$tanggal  = $_POST['tanggal'];
$jumlah   = $_POST['jumlah'];
$total    = $_POST['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Review Pesanan</title>

<style>
body {
    font-family: Arial;
    background: #121212;
    color: white;
    margin: 0;
}

/* WRAPPER */
.wrapper {
    display: flex;
    width: 90%;
    margin: 30px auto;
    gap: 20px;
}

/* LEFT */
.left {
    flex: 2;
}

/* RIGHT */
.right {
    flex: 1;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
}

/* CARD */
.card {
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
}

/* TITLE */
h2 {
    color: orange;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    background: orange;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #ff8800;
}
</style>

</head>
<body>

<div class="wrapper">

<!-- KIRI -->
<div class="left">

<div class="card">
<h2>Data Pemesan</h2>

<p><b><?= $nama_pemesan ?></b></p>
<p><?= $hp ?></p>
<p><?= $email ?></p>
</div>

<div class="card">
<h2>Detail Penumpang</h2>

<p><b><?= $nama_penumpang ?></b></p>
<p>NIK: <?= $nik ?></p>
</div>

<form action="proses_pesan.php" method="POST">

<input type="hidden" name="nama_pemesan" value="<?= $nama_pemesan ?>">
<input type="hidden" name="hp" value="<?= $hp ?>">
<input type="hidden" name="email" value="<?= $email ?>">
<input type="hidden" name="nama_penumpang" value="<?= $nama_penumpang ?>">
<input type="hidden" name="nik" value="<?= $nik ?>">

<input type="hidden" name="asal" value="<?= $asal ?>">
<input type="hidden" name="tujuan" value="<?= $tujuan ?>">
<input type="hidden" name="tanggal" value="<?= $tanggal ?>">
<input type="hidden" name="jumlah" value="<?= $jumlah ?>">
<input type="hidden" name="total" value="<?= $total ?>">

<button type="submit">Bayar Sekarang</button>

</form>

</div>

<!-- KANAN -->
<div class="right">

<h2>Detail Perjalanan</h2>

<p><b><?= $asal ?> → <?= $tujuan ?></b></p>
<p><?= $tanggal ?></p>

<hr>

<p>Penumpang: <?= $jumlah ?></p>

<hr>

<h2>Total</h2>
<h3 style="color:orange;">Rp <?= number_format($total) ?></h3>

</div>

</div>

</body>
</html>