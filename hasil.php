<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$asal     = $_GET['asal'];
$tujuan   = $_GET['tujuan'];
$tanggal  = $_GET['tanggal'];
$dewasa   = $_GET['dewasa'];
$bayi     = isset($_GET['bayi']) ? $_GET['bayi'] : 0;
$nama     = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Hasil Pencarian</title>

<style>
body {
    font-family: Arial;
    background: #121212;
    margin: 0;
    color: white;
}

.header {
    background: #1e1e1e;
    color: orange;
    padding: 15px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.container {
    width: 80%;
    margin: 20px auto;
}

.card {
    background: #1e1e1e;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 5px 15px rgba(255,140,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.02);
    box-shadow: 0 0 15px orange;
}

.jam {
    text-align: center;
}

.harga {
    text-align: right;
}

.harga h3 {
    color: orange;
}

button {
    background: orange;
    border: none;
    color: black;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #ff8800;
}

.btn-back {
    background: transparent;
    border: 1px solid orange;
    color: orange;
}
</style>

</head>
<body>

<div class="header">
    <div>
        <?= $asal ?> → <?= $tujuan ?> | <?= $tanggal ?> | <?= $dewasa ?> Dewasa
    </div>

    <!-- tombol kembali FIX -->
    <a href="index.php">
        <button class="btn-back">⬅ Kembali</button>
    </a>
</div>

<div class="container">

<!-- EKONOMI -->
<div class="card">
    <div>
        <h3>Ekonomi (C)</h3>
        <p>Langsung</p>
    </div>

    <div class="jam">
        <b>09:00</b><br>6j 25m<br><b>15:25</b>
    </div>

    <div class="harga">
        <h3>Rp 32.000</h3>

        <form action="checkout.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="asal" value="<?= $asal ?>">
            <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
            <input type="hidden" name="bayi" value="<?= $bayi ?>">
            <input type="hidden" name="kelas" value="Ekonomi">
            <input type="hidden" name="total" value="<?= 32000 * $dewasa ?>">
            <button type="submit">Pilih</button>
        </form>
    </div>
</div>

<!-- BISNIS -->
<div class="card">
    <div>
        <h3>Bisnis (BD)</h3>
        <p>Langsung</p>
    </div>

    <div class="jam">
        <b>20:15</b><br>6j 10m<br><b>02:25</b>
    </div>

    <div class="harga">
        <h3>Rp 200.000</h3>

        <form action="checkout.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="asal" value="<?= $asal ?>">
            <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
            <input type="hidden" name="bayi" value="<?= $bayi ?>">
            <input type="hidden" name="kelas" value="Bisnis">
            <input type="hidden" name="total" value="<?= 200000 * $dewasa ?>">
            <button type="submit">Pilih</button>
        </form>
    </div>
</div>

<!-- EKSEKUTIF -->
<div class="card">
    <div>
        <h3>Eksekutif (AD)</h3>
        <p>Langsung</p>
    </div>

    <div class="jam">
        <b>20:15</b><br>6j 10m<br><b>02:25</b>
    </div>

    <div class="harga">
        <h3>Rp 265.000</h3>

        <form action="checkout.php" method="POST">
            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="asal" value="<?= $asal ?>">
            <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
            <input type="hidden" name="bayi" value="<?= $bayi ?>">
            <input type="hidden" name="kelas" value="Eksekutif">
            <input type="hidden" name="total" value="<?= 265000 * $dewasa ?>">
            <button type="submit">Pilih</button>
        </form>
    </div>
</div>

</div>

</body>
</html>