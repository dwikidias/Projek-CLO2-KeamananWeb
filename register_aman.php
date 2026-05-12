<?php
// Koneksi database menggunakan user dengan hak akses terbatas
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // --- PENGAMANAN 1: Bounds Checking (Anti-Buffer Overflow) ---
    // Membatasi panjang input di sisi server untuk menjaga Availability [cite: 13, 14]
    if (strlen($user) > 50 || strlen($pass) > 100) {
        header("Location: register_aman.php?msg=Input_terlalu_panjang_maks_50_karakter");
        exit();
    }

    // --- PENGAMANAN 2: Password Hashing & Salting ---
    // Menggunakan BCRYPT untuk menjamin privasi dan keamanan data [cite: 12]
    $hashed_password = password_hash($pass, PASSWORD_BCRYPT);

    // --- PENGAMANAN 3: Prepared Statements ---
    // Memisahkan instruksi SQL dari data input untuk mencegah SQL Injection [cite: 9, 10]
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
    mysqli_stmt_bind_param($stmt, "ss", $user, $hashed_password);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login_aman.php';</script>";
    } else {
        $error = "Registrasi Gagal! Username mungkin sudah digunakan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Forum Diskusi NIM 134</title>
    <style>
        /* Tampilan disamakan dengan tema Merah Marun versi rentan */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #fce4ec; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .register-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 340px; border-top: 6px solid #880e4f; text-align: center; }
        h2 { color: #880e4f; margin-bottom: 25px; font-weight: bold; text-transform: uppercase; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .btn-maroon { background-color: #a71b48; color: white; border: none; width: 100%; padding: 12px; cursor: pointer; border-radius: 6px; font-size: 16px; font-weight: bold; margin-top: 15px; transition: 0.3s; }
        .btn-maroon:hover { background-color: #880e4f; }
        .error { color: #d32f2f; font-size: 13px; margin-bottom: 10px; font-weight: bold; background: #ffebee; padding: 8px; border-radius: 4px; }
        .link { margin-top: 20px; font-size: 14px; color: #1565c0; text-decoration: none; display: block; }
    </style>
</head>
<body>
    <div class="register-card">
        <h2>REGISTER</h2>
        <p style="font-size: 12px; color: #666; margin-top:-15px; margin-bottom: 20px;">Projek CLO 2 - Secure Registration</p>
        
        <?php 
            if(isset($_GET['msg'])) echo "<div class='error'>⚠️ " . htmlspecialchars($_GET['msg']) . "</div>"; 
            if(isset($error)) echo "<div class='error'>$error</div>";
        ?>
        
        <form method="POST">
            <input type="text" name="username" maxlength="50" placeholder="Buat Username (Maks 50)" required>
            <input type="password" name="password" maxlength="100" placeholder="Buat Password (Maks 100)" required>
            <button type="submit" class="btn-maroon">BUAT AKUN BARU</button>
        </form>
        
        <a href="login_aman.php" class="link">Sudah punya akun? Login di sini</a>
    </div>
</body>
</html>