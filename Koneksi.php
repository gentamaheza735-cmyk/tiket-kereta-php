<?php
$conn = mysqli_connect("localhost","root","","kereta");

if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}
?>