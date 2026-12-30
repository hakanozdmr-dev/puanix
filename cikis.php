<?php
session_start();
// Tüm oturum hafızasını siler
session_destroy();
// Ana sayfaya geri yollar
header("Location: index.php");
exit;
?>