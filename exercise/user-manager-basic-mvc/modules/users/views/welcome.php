<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trang chào mừng</title>
</head>
<body>
    <h1>Chào mừng, <?php echo htmlspecialchars($user['fullname']); ?>!</h1>
    <a href="?mod=user&controller=index&action=logout">Đăng xuất</a>
</body>
</html>