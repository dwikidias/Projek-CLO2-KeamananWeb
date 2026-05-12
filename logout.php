<?php
session_start();
session_destroy();
header("Location: login_rentan.php");
exit();
?>
