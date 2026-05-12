<?php
session_start();
// Koneksi database dengan user aman Anda
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

// Cek apakah koneksi TIDAK menggunakan HTTPS
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    // Opsi A: Alihkan otomatis ke HTTPS (Lebih User Friendly)
    $redirect_url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $redirect_url");
    exit();

    /* // Opsi B: Tolak akses dengan pesan error (Lebih tegas untuk demo)
    die("Akses Ditolak! Halaman aman ini wajib diakses melalui protokol HTTPS."); 
    */
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // PENGAMANAN 1: Prepared Statements (Mencegah SQL Injection)
    $stmt = mysqli_prepare($conn, "SELECT password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // PENGAMANAN 2: Verifikasi Hash (Materi Kriptografi)
        // Gunakan user 'admin' atau 'dwidias' yang sudah memiliki hash di database
        if (password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = $row['role'];
            header("Location: komentar_aman.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Forum Diskusi</title>
    <style>
        /* Tampilan disamakan dengan versi rentan (Merah Marun) */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #fce4ec; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 320px; border-top: 5px solid #880e4f; text-align: center; }
        h2 { color: #880e4f; margin-bottom: 25px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-maroon { background-color: #a71b48; color: white; border: none; width: 100%; padding: 12px; cursor: pointer; border-radius: 6px; font-size: 16px; font-weight: bold; margin-top: 15px; }
        .btn-maroon:hover { background-color: #880e4f; }
        .error { color: #d32f2f; font-size: 13px; margin-top: 10px; font-weight: bold; }
        .link { margin-top: 20px; font-size: 14px; color: #1565c0; text-decoration: none; display: block; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>LOGIN</h2>
        <p style="font-size: 12px; color: #666; margin-top:-20px;">Projek CLO 2</p>
        
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-maroon">LOGIN</button>
        </form>
        
        <a href="register_aman.php" class="link">Belum punya akun? Daftar di sini</a>
    </div>
</body>
</html>