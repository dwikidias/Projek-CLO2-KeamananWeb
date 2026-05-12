<?php
$conn = mysqli_connect("127.0.0.1", "dvwa", "dvwa123", "dvwa");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi berhasil!";
?>
