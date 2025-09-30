<!-- navbar.php -->
<?php
  $current = basename($_SERVER['PHP_SELF']); // e.g. 'about.php'
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">我的網站</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= $current == 'index.php' ? 'active' : '' ?>" href="index.php">首頁</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current == 'about.php' ? 'active' : '' ?>" href="about.php">關於我們</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current == 'contact.php' ? 'active' : '' ?>" href="contact.php">聯絡我們</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

