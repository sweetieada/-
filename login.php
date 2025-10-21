<?php
session_start();

// 假設的帳號資料
$users = [
  "root"  => ["password" => "password", "name" => "管理員", "role" => "teacher"],
  "user1" => ["password" => "pw1", "name" => "小明", "role" => "student"],
  "user2" => ["password" => "pw2", "name" => "小華", "role" => "student"],
  "user3" => ["password" => "pw3", "name" => "小美", "role" => "student"],
  "user4" => ["password" => "pw4", "name" => "小強", "role" => "student"],
];

$msg = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $account = $_POST["account"] ?? "";
    $password = $_POST["password"] ?? "";

    if (isset($users[$account]) && $users[$account]["password"] === $password) {
        $_SESSION["account"] = $account;
        $_SESSION["name"] = $users[$account]["name"];
        $_SESSION["role"] = $users[$account]["role"];
        header("Location: index.php");
        exit;
    } else {
        $msg = "帳號或密碼錯誤";
    }
}
?>

<?php include('header.php'); ?>

<h1>登入</h1>

<form method="post" action="login.php">
    <div class="mb-3">
        <label for="account" class="form-label">帳號</label>
        <input type="text" class="form-control" id="account" name="account" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">密碼</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">登入</button>
</form>

<?php if ($msg): ?>
    <div class="alert alert-danger mt-3" role="alert">
        <?=htmlspecialchars($msg)?>
    </div>
<?php endif; ?>

<?php include('footer.php'); ?>
