<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];

    // 假設申請者的名稱從 SESSION 取得 (你可以根據實際需求修改)
    $applicant_name = $_SESSION['user']; 

    // 記錄申請資料到資料庫
    $stmt = $conn->prepare("INSERT INTO applications (job_id, applicant_name) VALUES (?, ?)");
    $stmt->bind_param("is", $job_id, $applicant_name);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>申請成功！</div>";
    } else {
        echo "<div class='alert alert-danger'>申請失敗，請再試一次。</div>";
    }
}
?>
<a href="job.php" class="btn btn-primary">返回職缺頁面</a>
