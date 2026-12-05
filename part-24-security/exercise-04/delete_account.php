<?php
require_once __DIR__ . "/db/bootstrap.php";

// Chưa đăng nhập thì không xóa được gì
if (empty($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

// Đã vá CSRF: CHỈ chấp nhận POST và CSRF token phải hợp lệ
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !verify_csrf_token($_POST["csrf_token"] ?? null)) {
    http_response_code(403);
    exit("Yêu cầu không hợp lệ.");
}

$id = (int) $_SESSION["user"]["id"];

$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

$_SESSION = [];
session_destroy();

header("Location: login.php?deleted=1");
exit;