<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tiket Kereta</title>

<style>
body {
    font-family: Arial;
    background: #121212;
    margin: 0;
    color: white;
}

/* SEARCH BOX */
.search-box {
    width: 85%;
    margin: 40px auto;
    background: #1e1e1e;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(255,140,0,0.2);
}

.title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 30px;
    color: orange;
}

/* ROW */
.row {
    display: flex;
    gap: 30px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

/* INPUT GROUP */
.input-group {
    flex: 1;
    min-width: 220px;
    display: flex;
    flex-direction: column;

    background: #181818;
    padding: 15px;
    border-radius: 12px;
    border: 1px solid #333;

    overflow: hidden; /* 🔥 FIX BIAR GA KELUAR */
}

/* LABEL */
label {
    font-size: 13px;
    color: #bbb;
    margin-bottom: 6px;
}

/* INPUT */
input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #444;
    background: #2a2a2a;
    color: white;

    box-sizing: border-box; /* 🔥 FIX UTAMA */
}

input::placeholder {
    color: #888;
}

/* BUTTON WRAPPER */
.btn-wrapper {
    display: flex;
    align-items: flex-end;
}

/* BUTTON */
.btn-cari {
    background: orange;
    color: black;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    cursor: pointer;
    height: 50px;
    font-weight: bold;
}

.btn-cari:hover {
    background: #ff8800;
}

/* SECTION */
.section {
    text-align: center;
    margin-top: 50px;
}

.section h2 {
    color: orange;
}

/* CARDS */
.cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px;
    flex-wrap: wrap;
}

.card {
    width: 300px;
    background: #1e1e1e;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(255,140,0,0.15);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 0 15px orange;
}

.card img {
    width: 100%;
    height: 170px;
    object-fit: cover;
}

.card-body {
    padding: 15px;
}

.route {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
    font-size: 15px;
    color: #ddd;
}
</style>

</head>
<body>

<div class="search-box">

<div class="title">🚆 Tiket Kereta Api</div>

<form action="hasil.php" method="GET">

<!-- ROW 1 -->
<div class="row">
    <div class="input-group">
        <label>Asal</label>
        <input type="text" name="asal" placeholder="Contoh: Kertapati (KPT)" required>
    </div>

    <div class="input-group">
        <label>Tujuan</label>
        <input type="text" name="tujuan" placeholder="Contoh: Lubuk Linggau (LLG)" required>
    </div>
</div>

<!-- ROW 2 -->
<div class="row">
    <div class="input-group">
        <label>Tanggal Berangkat</label>
        <input type="date" name="tanggal" required>
    </div>

    <div class="input-group">
        <label>Dewasa</label>
        <input type="number" name="dewasa" value="1" required>
    </div>

    <div class="input-group">
        <label>Bayi</label>
        <input type="number" name="bayi" value="0" required>
    </div>

    <div class="btn-wrapper">
        <button type="submit" class="btn-cari">🔍 Cari Tiket</button>
    </div>
</div>

<input type="hidden" name="nama" value="<?= $_SESSION['username']; ?>">

</form>

</div>

<!-- SECTION -->
<div class="section">
<h2>Rute Kereta Api Terpopuler</h2>

<div class="cards">

<div class="card">
<img src="https://i.pinimg.com/1200x/a1/71/9a/a1719a7765428eb512ff97a079ee2983.jpg">
<div class="card-body">
<div class="route"><span>Bandung</span><span>100rb</span></div>
<div class="route"><span>Yogyakarta</span><span>215rb</span></div>
<div class="route"><span>Surabaya</span><span>410rb</span></div>
</div>
</div>

<div class="card">
<img src="https://i.pinimg.com/1200x/78/72/46/787246d1cc3f970fbbf7b5e2035db2b5.jpg">
<div class="card-body">
<div class="route"><span>Jakarta</span><span>90rb</span></div>
<div class="route"><span>Yogyakarta</span><span>215rb</span></div>
<div class="route"><span>Surabaya</span><span>425rb</span></div>
</div>
</div>

<div class="card">
<img src="https://i.pinimg.com/1200x/25/8d/c4/258dc49ed683ac0e3bf6807dd713bed0.jpg">
<div class="card-body">
<div class="route"><span>Malang</span><span>35rb</span></div>
<div class="route"><span>Jakarta</span><span>375rb</span></div>
<div class="route"><span>Yogyakarta</span><span>235rb</span></div>
</div>
</div>

</div>
</div>

</body>
</html>4