<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <title>活動報名系統</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">活動報名系統</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'index.php') ? 'active' : '' ?>" href="index.php">首頁</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'status.php') ? 'active' : '' ?>" href="status.php">迎新茶會報名</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'conference.php') ? 'active' : '' ?>" href="conference.php">資管一日營報名</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
