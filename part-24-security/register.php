<?php
require_once __DIR__ . "/db/bootstrap.php";

$errors   = [];
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Lấy dữ liệu
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // 2. Validate (kiểm tra dữ liệu)
    if ($username === "") {
        $errors["username"] = "Vui lòng nhập tên đăng nhập.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $errors["username"] = "Tên đăng nhập 3–50 ký tự, chỉ gồm chữ, số và dấu _.";
    }

    if (strlen($password) < 6) {
        $errors["password"] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }

    // 3. Kiểm tra username đã tồn tại chưa
    if (empty($errors)) {
        $safe_username = escape_string($username);
        $count = db_num_rows("SELECT id FROM users WHERE username = '{$safe_username}'");

        if ($count > 0) {
            $errors["username"] = "Tên đăng nhập đã tồn tại.";
        }
    }

    // 4. Lưu vào database với mật khẩu đã BĂM
    if (empty($errors)) {
        db_insert("users", [
            "username" => $username,
            "password" => password_hash($password, PASSWORD_DEFAULT),
        ]);

        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
</head>
<body>
    <h1>Đăng ký tài khoản</h1>

    <form method="post">
        <p>
            <label>Tên đăng nhập</label><br>
            <input type="text" name="username" value="<?php echo e($username); ?>">
            <?php if (isset($errors["username"])) { ?>
                <br><span style="color:red"><?php echo e($errors["username"]); ?></span>
            <?php } ?>
        </p>

        <p>
            <label>Mật khẩu</label><br>
            <input type="password" name="password">
            <?php if (isset($errors["password"])) { ?>
                <br><span style="color:red"><?php echo e($errors["password"]); ?></span>
            <?php } ?>
        </p>

        <button type="submit">Đăng ký</button>
    </form>

    <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
</body>
</html>