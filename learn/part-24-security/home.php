<?php
require_once __DIR__ . "/db/bootstrap.php";
// Chưa đăng nhập -> trả về trang đăng nhập
if (empty($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
</head>
<body>
    <h1>Xin chào, <?php echo e($user["username"]); ?>! 👋</h1>
    <p>Bạn đã đăng nhập thành công.</p>
    <p><a href="logout.php">Đăng xuất</a></p>
</body>
</html>