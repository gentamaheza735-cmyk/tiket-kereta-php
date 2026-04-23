<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    font-family: Arial;
    background: #121212;
    margin: 0;
    color: white;
}

/* navbar */
.navbar {
    background: #1e1e1e;
    color: orange;
    padding: 15px;
    font-size: 20px;
    text-align: center;
}

/* container */
.container {
    width: 350px;
    margin: 80px auto;
    background: #1e1e1e;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(255,140,0,0.2);
}

/* judul */
h2 {
    text-align: center;
    color: orange;
}

/* input */
input {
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
    padding: 10px;
    background: orange;
    color: black;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #ff8800;
}

/* error (dipindah ke bawah password) */
.error {
    background: #ff4d4d;
    color: white;
    padding: 8px;
    border-radius: 6px;
    margin-top: 5px;
    text-align: center;
}

/* link */
.link {
    text-align: center;
    margin-top: 10px;
}

.link a {
    color: orange;
}
</style>

</head>
<body>

<div class="navbar">
🚆 Tiket Kereta
</div>

<div class="container">

<h2>Login</h2>

<form action="proses_login.php" method="POST">

<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<?php
// ERROR DIPINDAH KE SINI (bawah password)
if(isset($_GET['error'])){
    echo "<div class='error'>";

    if($_GET['error'] == "username"){
        echo "Username tidak ditemukan!";
    } elseif($_GET['error'] == "password"){
        echo "Password salah!";
    }

    echo "</div>";
}
?>

<button type="submit">Login</button>

</form>

<div class="link">
<a href="register.php">Belum punya akun? Daftar</a>
</div>

</div>

</body>
</html>