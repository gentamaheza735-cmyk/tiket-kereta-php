<?php
include 'koneksi.php';

$id=$_POST['id'];
$nama=$_POST['nama'];
$asal=$_POST['asal'];
$tujuan=$_POST['tujuan'];
$tanggal=$_POST['tanggal'];
$jumlah=$_POST['jumlah'];
$tipe=$_POST['tipe_kursi'];

if ($tipe=="Ekonomi") $harga=100000;
elseif ($tipe=="Bisnis") $harga=200000;
else $harga=350000;

$total=$harga*$jumlah;

mysqli_query($conn,"UPDATE tiket SET
nama='$nama',
asal='$asal',
tujuan='$tujuan',
tanggal='$tanggal',
jumlah='$jumlah',
tipe_kursi='$tipe',
harga='$total'
WHERE id='$id'");

header("Location: tiket.php");
?>