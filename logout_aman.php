<?php
session_start();
session_destroy();
header("Location: login_aman.php"); // Melempar ke Login versi Aman
exit();
?>
