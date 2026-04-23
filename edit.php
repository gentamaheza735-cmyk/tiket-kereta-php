<?php
include 'koneksi.php';
$id=$_GET['id'];
$data=mysqli_query($conn,"SELECT * FROM tiket WHERE id='$id'");
$d=mysqli_fetch_array($data);
?>

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $d['id'] ?>">

Nama: <input type="text" name="nama" value="<?= $d['nama'] ?>"><br>
Asal: <input type="text" name="asal" value="<?= $d['asal'] ?>"><br>
Tujuan: <input type="text" name="tujuan" value="<?= $d['tujuan'] ?>"><br>
Tanggal: <input type="date" name="tanggal" value="<?= $d['tanggal'] ?>"><br>
Jumlah: <input type="number" name="jumlah" value="<?= $d['jumlah'] ?>"><br>

Tipe:
<select name="tipe_kursi">
<option <?= $d['tipe_kursi']=="Ekonomi"?"selected":"" ?>>Ekonomi</option>
<option <?= $d['tipe_kursi']=="Bisnis"?"selected":"" ?>>Bisnis</option>
<option <?= $d['tipe_kursi']=="Eksekutif"?"selected":"" ?>>Eksekutif</option>
</select>

<button>Update</button>
</form>