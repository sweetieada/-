<?php include('header.php'); ?>

<h2>資管一日營報名</h2>

<form method="post" action="conference.php">
  <div class="mb-3">
    <label>身分：</label><br/>
    <input type="radio" name="role" value="teacher" id="teacher" <?= (isset($_POST['role']) && $_POST['role']=='teacher') ? 'checked' : '' ?> /> 
    <label for="teacher">老師</label>
    <input type="radio" name="role" value="student" id="student" <?= (isset($_POST['role']) && $_POST['role']=='student') ? 'checked' : '' ?> />
    <label for="student">學生</label>
  </div>
  <div class="mb-3">
    <label>報名場次：</label><br/>
    <input type="checkbox" name="session[]" value="morning" id="morning" <?= (isset($_POST['session']) && in_array('morning', $_POST['session'])) ? 'checked' : '' ?> />
    <label for="morning">上午場 (150元)</label><br/>
    <input type="checkbox" name="session[]" value="afternoon" id="afternoon" <?= (isset($_POST['session']) && in_array('afternoon', $_POST['session'])) ? 'checked' : '' ?> />
    <label for="afternoon">下午場 (100元)</label>
  </div>
  <div class="mb-3">
    <label>午餐：</label><br/>
    <input type="checkbox" name="lunch" value="yes" id="lunch" <?= (isset($_POST['lunch']) && $_POST['lunch'] == 'yes') ? 'checked' : '' ?> />
    <label for="lunch">需要午餐 (50元)</label>
  </div>
  <button type="submit" class="btn btn-primary">計算費用</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $role = $_POST['role'] ?? '';
  $sessions = $_POST['session'] ?? [];
  $lunch = $_POST['lunch'] ?? '';

  $cost = 0;
  if ($role === 'teacher') {
    $cost = 0;
  } elseif ($role === 'student') {
    foreach ($sessions as $s) {
      if ($s === 'morning') $cost += 150;
      if ($s === 'afternoon') $cost += 100;
    }
    if ($lunch === 'yes') $cost += 50;
  }

  echo "<div class='alert alert-info mt-3'>您的報名費用是：<strong>{$cost} 元</strong></div>";
}
?>

<?php include('footer.php'); ?>
