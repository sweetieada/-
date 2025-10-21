<?php
session_start();
if (!isset($_SESSION['account'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// 查詢職缺資料
$sql = "SELECT * FROM job ORDER BY pdate DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("查詢失敗: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>職缺列表</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
</head>
<body>

<table id="jobTable" class="display">
    <thead>
        <tr>
            <th>ID</th>
            <th>公司</th>
            <th>內容</th>
            <th>日期</th>
        </tr>
    </thead>
    <tbody>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['postid']) ?></td>
                <td><?= htmlspecialchars($row['company']) ?></td>
                <td><?= htmlspecialchars($row['content']) ?></td>
                <td><?= htmlspecialchars($row['pdate']) ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">沒有資料</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<script>
$(document).ready(function () {
    $('#jobTable').DataTable(); // 套用 DataTable
});
</script>

</body>
</html>
