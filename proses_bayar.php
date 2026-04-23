<?php
$metode = $_POST['metode'];
$nama   = $_POST['nama'];
$total  = $_POST['total'];

echo "<h2>Pembayaran Berhasil</h2>";
echo "Nama: $nama <br>";
echo "Metode: $metode <br>";
echo "Total: Rp $total <br>";

if($metode == "QRIS"){
    echo "<p>Silakan scan QR Code (simulasi)</p>";
} else {
    echo "<p>Silakan bayar di $metode</p>";
}
?>