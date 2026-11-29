<?php
require_once __DIR__ . "/db/bootstrap.php";
header("Content-Type: application/json; charset=utf-8");

$keyword = trim($_GET["keyword"] ?? "");

// 1. Chuẩn bị "khuôn" câu SQL với dấu ? giữ chỗ
$stmt = mysqli_prepare($conn, "SELECT id, name, price FROM products WHERE name LIKE ? ORDER BY id ASC");

// 2. Gắn giá trị vào dấu ?
$like = "%" . $keyword . "%";
mysqli_stmt_bind_param($stmt, "s", $like);

// 3. Chạy câu lệnh và lấy kết quả
mysqli_stmt_execute($stmt);
$result   = mysqli_stmt_get_result($stmt);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

echo json_encode([
    "status"   => "success",
    "products" => $products,
], JSON_UNESCAPED_UNICODE);