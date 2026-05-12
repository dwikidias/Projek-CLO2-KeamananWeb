<?php
session_start();
$conn = mysqli_connect("localhost", "dwiki_user", "password_aman_123", "projek_cl02");

// Proteksi: Jika belum login, tendang balik ke login
if (!isset($_SESSION['username'])) {
    header("Location: login_rentan.php");
    exit();
}

// Logika Hapus (Proteksi Access Control)
if (isset($_GET['hapus'])) {
    if ($_SESSION['role'] == 'admin') {
        $id_hapus = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM comments WHERE id = $id_hapus");
        header("Location: komentar_rentan.php");
    } else {
        echo "<script>alert('AKSES DITOLAK: Anda bukan Admin!'); window.location='komentar_rentan.php';</script>";
        exit();
    }
}

// Logika Input Komentar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $komentar = $_POST['komentar'];
    $author = $_SESSION['username'];
    mysqli_query($conn, "INSERT INTO comments (isi_komentar, author) VALUES ('$komentar', '$author')");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Forum Diskusi </title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #eceff1; padding: 20px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #b71c1c; border-bottom: 2px solid #b71c1c; padding-bottom: 10px; }
        .user-info { font-size: 13px; color: #555; background: #eee; padding: 5px 10px; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
        textarea { width: 100%; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin: 10px 0; box-sizing: border-box; }
        .btn-send { background: #b71c1c; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .item { background: #fff5f5; padding: 15px; border-radius: 8px; margin-bottom: 12px; border: 1px solid #ffcdd2; position: relative; }
        .btn-del { color: #b71c1c; text-decoration: none; font-size: 11px; font-weight: bold; position: absolute; right: 10px; top: 10px; }
        .logout { float: right; color: #b71c1c; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h2>Forum Diskusi </h2>
    <div class="user-info">Login sebagai: <strong><?php echo $_SESSION['username']; ?></strong> (<?php echo $_SESSION['role']; ?>)</div>
    
    <form method="POST">
        <textarea name="komentar" rows="3" placeholder="Tulis komentar..."></textarea>
        <button type="submit" class="btn-send">KIRIM</button>
    </form>

    <div class="feed">
        <h3>Komentar Terkini:</h3>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)) {
            echo "<div class='item'>";
            echo "<strong>" . ($row['author'] ?? 'Guest') . ":</strong> " . $row['isi_komentar'];
            
            // Tombol Hapus HANYA muncul jika role adalah admin
            if ($_SESSION['role'] == 'admin') {
                echo "<a href='?hapus=" . $row['id'] . "' class='btn-del' onclick='return confirm(\"Yakin hapus?\")'>[HAPUS]</a>";
            }
            
            echo "</div>";
        }
        ?>
    </div>
</div>
</body>
</html>