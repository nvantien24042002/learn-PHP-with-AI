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
    <!-- Đã vá CSRF: dùng POST + CSRF token -->
    <form action="delete_account.php" method="post"
        onsubmit="return confirm('Bạn chắc chắn muốn XÓA tài khoản? Không thể khôi phục!');">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <button type="submit" style="color:red">🗑 Xóa tài khoản</button>
    </form>
</body>
</html>