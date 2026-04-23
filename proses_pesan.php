<?php
include 'koneksi.php';

// biar gak error kalau data kosong
$nama     = $_POST['nama'] ?? '';
$asal     = $_POST['asal'] ?? '';
$tujuan   = $_POST['tujuan'] ?? '';
$tanggal  = $_POST['tanggal'] ?? '';
$dewasa   = $_POST['dewasa'] ?? 0;
$bayi     = $_POST['bayi'] ?? 0;
$total    = $_POST['total'] ?? 0;
$metode   = $_POST['metode'] ?? '';

// kode pembayaran random
$kode = rand(100000, 999999);
?>

<!DOCTYPE html>
<html>
<head>
<title>Konfirmasi Pembayaran</title>

<style>
body {
    font-family: Arial;
    background: #0d0d0d;
    color: white;
}

.container {
    width: 450px;
    margin: 50px auto;
    background: #1a1a1a;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(255,165,0,0.2);
}

h2 {
    color: orange;
}

.box {
    background: #2a2a2a;
    padding: 15px;
    border-radius: 8px;
    margin-top: 10px;
}

button {
    width: 100%;
    padding: 12px;
    background: orange;
    border: none;
    color: black;
    font-weight: bold;
    border-radius: 8px;
    margin-top: 15px;
    cursor: pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>✅ Pembayaran Berhasil</h2>

<div class="box">
<p><b>Nama:</b> <?= $nama ?></p>
<p><b>Rute:</b> <?= $asal ?> → <?= $tujuan ?></p>
<p><b>Tanggal:</b> <?= $tanggal ?></p>
<p><b>Dewasa:</b> <?= $dewasa ?> tiket</p>
<p><b>Bayi:</b> <?= $bayi ?> tiket</p>
<p><b>Total:</b> Rp <?= number_format($total) ?></p>
</div>

<div class="box">
<p><b>Metode Pembayaran:</b> <?= $metode ?></p>

<?php if($metode == "QRIS") { ?>
    <p>Silakan scan QR Code di bawah ini:</p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= $kode ?>">
<?php } else { ?>
    <p>Silakan bayar di <b><?= $metode ?></b></p>
    <p><b>Kode Pembayaran:</b> <?= $kode ?></p>
<?php } ?>
</div>

<button onclick="window.location.href='index.php'">Kembali ke Home</button>

</div>

</body>
</html>