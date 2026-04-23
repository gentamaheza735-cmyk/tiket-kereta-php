<?php
include 'koneksi.php';

$nama     = $_POST['nama'];
$asal     = $_POST['asal'];
$tujuan   = $_POST['tujuan'];
$tanggal  = $_POST['tanggal'];
$dewasa   = $_POST['dewasa'];
$bayi     = $_POST['bayi'];

// harga
$harga_dewasa = 150000;
$harga_bayi   = 50000;

// total
$total = ($dewasa * $harga_dewasa) + ($bayi * $harga_bayi);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>

<style>
body {
    font-family: Arial;
    background: #f5f7fa;
}

.container {
    width: 400px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

button {
    width: 100%;
    padding: 10px;
    background: orange;
    border: none;
    color: white;
}
</style>

</head>
<body>

<div class="container">

<h2>💳 Pembayaran</h2>

<p>Nama: <?= $nama ?></p>
<p>Rute: <?= $asal ?> → <?= $tujuan ?></p>
<p>Tanggal: <?= $tanggal ?></p>
<p>Dewasa: <?= $dewasa ?> tiket</p>
<p>Bayi: <?= $bayi ?> tiket</p>

<hr>

<p>Harga Dewasa: Rp <?= number_format($harga_dewasa) ?></p>
<p>Harga Bayi: Rp <?= number_format($harga_bayi) ?></p>

<h3>Total: Rp <?= number_format($total) ?></h3>

<form action="proses_pesan.php" method="POST">

<input type="hidden" name="nama" value="<?= $nama ?>">
<input type="hidden" name="asal" value="<?= $asal ?>">
<input type="hidden" name="tujuan" value="<?= $tujuan ?>">
<input type="hidden" name="tanggal" value="<?= $tanggal ?>">
<input type="hidden" name="dewasa" value="<?= $dewasa ?>">
<input type="hidden" name="bayi" value="<?= $bayi ?>">
<input type="hidden" name="total" value="<?= $total ?>">

<button type="submit">Bayar Sekarang</button>

</form>

</div>

</body>
</html>