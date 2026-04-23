<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$nama     = isset($_POST['nama']) ? $_POST['nama'] : '';
$asal     = $_POST['asal'];
$tujuan   = $_POST['tujuan'];
$tanggal  = $_POST['tanggal'];
$dewasa   = $_POST['dewasa'];
$bayi     = isset($_POST['bayi']) ? $_POST['bayi'] : 0;
$total    = $_POST['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout Tiket</title>

<style>
body {
    font-family: Arial;
    background: #121212;
    margin: 0;
    color: white;
}

/* Navbar */
.navbar {
    background: #1e1e1e;
    color: orange;
    padding: 15px;
    font-weight: bold;
}

/* Layout */
.wrapper {
    display: flex;
    width: 90%;
    margin: 30px auto;
    gap: 20px;
}

/* kiri */
.left {
    flex: 2;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(255,140,0,0.1);
}

/* kanan */
.right {
    flex: 1;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    height: fit-content;
    box-shadow: 0 5px 15px rgba(255,140,0,0.1);
}

/* input */
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #333;
    background: #2a2a2a;
    color: white;
}

input::placeholder {
    color: #888;
}

/* button */
button {
    width: 100%;
    padding: 12px;
    background: orange;
    color: black;
    border: none;
    border-radius: 8px;
    margin-top: 10px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #ff8800;
}

/* garis */
hr {
    border: 1px solid #333;
}

/* judul */
h2, h3 {
    color: orange;
}
</style>

</head>
<body>

<div class="navbar">
🚆 Checkout Tiket
</div>

<div class="wrapper">

<!-- KIRI -->
<div class="left">

<h2>Data Pemesan</h2>

<form action="review.php" method="POST">

<label>Nama Lengkap</label>
<input type="text" name="nama_pemesan" required>

<label>No Handphone</label>
<input type="text" name="hp" required>

<label>Email</label>
<input type="email" name="email" required>

<h3>Detail Penumpang</h3>

<label>Nama Penumpang</label>
<input type="text" name="nama_penumpang" required>

<label>NIK / KTP</label>
<input type="text" name="nik" required>

<!-- kirim data -->
<input type="hidden" name="nama" value="<?= $nama ?>">
<input type="hidden" name="asal" value="<?= $asal ?>">
<input type="hidden" name="tujuan" value="<?= $tujuan ?>">
<input type="hidden" name="tanggal" value="<?= $tanggal ?>">
<input type="hidden" name="jumlah" value="<?= $dewasa ?>">
<input type="hidden" name="total" value="<?= $total ?>">

<button type="submit">Lanjutkan</button>

</form>

</div>

<!-- KANAN -->
<div class="right">

<h3>Detail Perjalanan</h3>

<p><b><?= $asal ?> → <?= $tujuan ?></b></p>
<p><?= $tanggal ?></p>

<hr>

<p>Dewasa: <?= $dewasa ?></p>
<p>Bayi: <?= $bayi ?></p>

<hr>

<h2>Total</h2>
<h3>Rp <?= number_format($total) ?></h3>

</div>

</div>

</body>
</html>