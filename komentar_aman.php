<?php
session_start();
// PROTEKSI HALAMAN: Jika tidak ada session, lempar ke login
if (!isset($_SESSION['username'])) { 
    header("Location: login_aman.php"); 
    exit(); 
}

// KONEKSI DATABASE
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

// --- LOGIKA 1: TAMBAH KOMENTAR (Mencegah SQLi & Buffer Overflow) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['komentar'])) {
    $komentar = $_POST['komentar'];
    $author = $_SESSION['username'];

    // PENGAMANAN: Bounds Checking (Buffer Overflow Protection)
    if (strlen($komentar) > 500) {
        header("Location: komentar_aman.php?msg=Komentar_terlalu_panjang_maks_500_karakter");
        exit();
    }

    // PENGAMANAN: Prepared Statements (SQL Injection Protection)
    $stmt = mysqli_prepare($conn, "INSERT INTO comments (isi_komentar, author) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $komentar, $author);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: komentar_aman.php");
        exit();
    }
}

// --- LOGIKA 2: HAPUS KOMENTAR (Mencegah Broken Access Control) ---
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id_hapus = $_GET['hapus'];
    $stmt_del = mysqli_prepare($conn, "DELETE FROM comments WHERE id = ?");
    mysqli_stmt_bind_param($stmt_del, "i", $id_hapus);
    mysqli_stmt_execute($stmt_del);
    header("Location: komentar_aman.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Forum Diskusi</title>
    <style>
        /* Tampilan disamakan dengan versi rentan (Merah Marun) */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f1f8e9; padding: 20px; margin: 0; }
        .forum-container { max-width: 800px; margin: 20px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 6px solid #880e4f; }
        h2 { color: #880e4f; border-bottom: 2px solid #eeeeee; padding-bottom: 15px; margin-top: 0; }
        .user-status { background: #f5f5f5; padding: 12px; border-radius: 6px; font-size: 14px; color: #444; margin-bottom: 25px; border-left: 4px solid #880e4f; }
        textarea { width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 8px; resize: vertical; min-height: 100px; box-sizing: border-box; font-size: 15px; }
        .btn-maroon { background-color: #a71b48; color: white; border: none; padding: 12px 25px; cursor: pointer; border-radius: 6px; font-weight: bold; font-size: 14px; transition: 0.3s; margin-top: 10px; }
        .btn-maroon:hover { background-color: #880e4f; }
        .comment-box { margin-top: 35px; }
        .comment-item { background: #fff8f8; padding: 15px; margin-bottom: 15px; border: 1px solid #ffcdd2; border-radius: 8px; position: relative; }
        .comment-item strong { color: #880e4f; font-size: 15px; }
        .btn-delete { float: right; color: #d32f2f; text-decoration: none; font-size: 11px; font-weight: bold; border: 1px solid #d32f2f; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; }
        .btn-delete:hover { background: #d32f2f; color: white; }
        .alert { color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; border: 1px solid #ffcdd2; }
    </style>
</head>
<body>

<div class="forum-container">
    <h2>Forum Diskusi</h2>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert">⚠️ <?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="user-status">
        Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> 
        <span style="color: #666;">(Role: <?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        <a href="logout_aman.php" style="float: right; color: #d32f2f; font-weight: bold; text-decoration: none;">LOGOUT</a>
    </div>

    <form method="POST">
        <textarea name="komentar" maxlength="500" placeholder="Tulis komentar (Maksimal 500 karakter)..." required></textarea>
        <button type="submit" class="btn-maroon">KIRIM</button>
    </form>

    <div class="comment-box">
        <h3 style="color: #555;">Komentar Terkini:</h3>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<div class='comment-item'>";
            
            // TOMBOL HAPUS: Hanya tampil jika yang login adalah ADMIN
            if ($_SESSION['role'] == 'admin') {
                echo "<a href='?hapus=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Hapus komentar ini secara permanen?\")'>Hapus</a>";
            }

            // PENGAMANAN: htmlspecialchars (Stored XSS Protection)
            echo "<strong>" . htmlspecialchars($row['author']) . ":</strong><br>";
            echo nl2br(htmlspecialchars($row['isi_komentar']));
            
            echo "</div>";
        }
        ?>
    </div>
</div>

</body>
</html>