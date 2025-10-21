<?php
session_start();

// 登出功能處理
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<?php include('header.php'); ?>

<h1>歡迎來到活動報名系統</h1>
<p>請使用上方導覽列前往各活動報名頁面。</p>

<?php include('footer.php'); ?>
