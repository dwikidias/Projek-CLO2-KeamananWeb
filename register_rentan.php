<?php
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Secara default role diatur ke 'user' (bukan admin)
    $sql = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', 'user')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='login_rentan.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Baru</title>
    <style>
        body { font-family: Arial; background-color: #fce4ec; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 320px; border-top: 5px solid #b71c1c; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: #b71c1c; color: white; border: none; width: 100%; padding: 10px; cursor: pointer; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center; color:#b71c1c;">REGISTER</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Buat Username" required>
            <input type="password" name="password" placeholder="Buat Password" required>
            <button type="submit" class="btn">BUAT AKUN BARU</button>
        </form>
        <p style="text-align:center; font-size:12px; margin-top:15px;"><a href="login_rentan.php">Sudah punya akun? Login</a></p>
    </div>
</body>
</html>