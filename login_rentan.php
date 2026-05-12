<?php
session_start();
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

$status_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // KERENTANAN: SQL Injection (Materi 2.3)
    $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role']; // Mengambil role (admin/user)
        
        header("Location: komentar_rentan.php");
        exit();
    } else {
        $status_message = "<div class='alert error'>Login Gagal! Akun tidak ditemukan.</div>";
    }

    // Cek apakah koneksi sedang menggunakan HTTPS
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    // Paksa kembali ke HTTP biasa
    $redirect_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $redirect_url");
    exit();
    
    /* // Atau tampilkan pesan untuk menunjukkan ini jalur rentan
    die("Gunakan jalur HTTP biasa untuk mendemonstrasikan kerentanan Sniffing."); 
    */
}

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Rentan</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #fce4ec; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); width: 350px; border-top: 6px solid #b71c1c; }
        h2 { color: #b71c1c; text-align: center; margin-bottom: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #b71c1c; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; background-color: #ffcdd2; color: #c62828; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>LOGIN </h2>
        <p style="text-align:center; font-size:12px; color:#666;">Projek CLO 2</p>
        <?php echo $status_message; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn">LOGIN</button>
        </form>
        <p style="text-align:center; margin-top:15px; font-size:13px;">Belum punya akun? <a href="register_rentan.php">Daftar di sini</a></p>
    </div>
</body>
</html>