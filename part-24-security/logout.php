<?php
require_once __DIR__ . "/db/bootstrap.php";

// 1. Xóa toàn bộ dữ liệu trong session
$_SESSION = [];

// 2. Hủy session trên server
session_destroy();

// 3. Quay về trang đăng nhập
header("Location: login.php");
exit;