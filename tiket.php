<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Data Tiket</title>

<style>
body {
    font-family: Arial;
    background: #f5f7fa;
    margin: 0;
}

.navbar {
    background: #1ba0e2;
    color: white;
    padding: 15px;
}

.container {
    width: 80%;
    margin: 30px auto;
}

.card {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.title {
    font-size: 18px;
    font-weight: bold;
}

.price {
    color: orange;
    font-weight: bold;
}

.btn {
    padding: 5px 10px;
    text-decoration: none;
    color: white;
    border-radius: 5px;
}

.edit { background: orange; }
.hapus { background: red; }
</style>

</head>
<body>

<div class="navbar">
📋 Tiket Saya
</div>

<div class="container">

<?php
$data = mysqli_query($conn,"SELECT * FROM tiket");

while($d = mysqli_fetch_array($data)){
?>

<div class="card">

<div class="title">
🚆 <?= $d['asal']; ?> → <?= $d['tujuan']; ?>
</div>

<p>
👤 <?= $d['nama']; ?><br>
📅 <?= $d['tanggal']; ?><br>
💺 <?= $d['tipe_kursi']; ?><br>
🎟️ <?= $d['jumlah']; ?> tiket
</p>

<div class="price">
Rp <?= number_format($d['harga']); ?>
</div>

<br>

<a href="edit.php?id=<?= $d['id'] ?>" class="btn edit">Edit</a>
<a href="hapus.php?id=<?= $d['id'] ?>" class="btn hapus" onclick="return confirm('Hapus?')">Hapus</a>

</div>

<?php } ?>

<a href="index.php">← Pesan Lagi</a>

</div>

</body>
</html>