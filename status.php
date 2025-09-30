<?php include('header.php'); ?>

<h2>迎新茶會報名</h2>

<form method="post" action="status.php">
  <div class="mb-3">
    <label>身分：</label><br/>
    <input type="radio" name="role" value="teacher" id="teacher" <?= (isset($_POST['role']) && $_POST['role']=='teacher') ? 'checked' : '' ?> /> 
    <label for="teacher">老師</label>
    <input type="radio" name="role" value="student" id="student" <?= (isset($_POST['role']) && $_POST['role']=='student') ? 'checked' : '' ?> />
    <label for="student">學生</label>
  </div>
  <div class="mb-3">
    <label>是否用餐：</label><br/>
    <input type="radio" name="meal" value="yes" id="meal_yes" <?= (isset($_POST['meal']) && $_POST['meal']=='yes') ? 'checked' : '' ?> />
    <label for="meal_yes">用餐</label>
    <input type="radio" name="meal" value="no" id="meal_no" <?= (isset($_POST['meal']) && $_POST['meal']=='no') ? 'checked' : '' ?> />
    <label for="meal_no">不用餐</label>
  </div>
  <button type="submit" class="btn btn-primary">計算費用</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $role = $_POST['role'] ?? '';
  $meal = $_POST['meal'] ?? '';

  $cost = 0;
  if ($role === 'teacher') {
    $cost = 0;
  } elseif ($role === 'student') {
    if ($meal === 'yes') {
      $cost = 60;
    } else {
      $cost = 0;
    }
  }

  echo "<div class='alert alert-info mt-3'>您的報名費用是：<strong>{$cost} 元</strong></div>";
}
?>

<?php include('footer.php'); ?>
