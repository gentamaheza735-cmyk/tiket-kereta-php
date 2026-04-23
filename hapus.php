<?php
include 'koneksi.php';
$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM tiket WHERE id='$id'");
header("Location: tiket.php");
?>