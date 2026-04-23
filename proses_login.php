<?php
session_start();
include 'koneksi.php';

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

// cek user di database
$data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");

if($data && mysqli_num_rows($data) > 0){

    $d = mysqli_fetch_assoc($data);

    // cek password
    if($pass == $d['password']){
        $_SESSION['username'] = $user;
        header("Location: index.php");
        exit;
    } else {
        header("Location: login.php?error=password");
        exit;
    }

} else {
    header("Location: login.php?error=username");
    exit;
}
?>