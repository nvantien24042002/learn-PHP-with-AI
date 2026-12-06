<?php
require_once __DIR__ . "/db/bootstrap.php";

const MAX_ATTEMPTS = 5;   // Số lần sai tối đa
const LOCK_MINUTES = 10;  // Thời gian khóa (phút)

// Đã đăng nhập rồi thì vào thẳng trang chủ
if (!empty($_SESSION["user"])) {
    header("Location: home.php");
    exit;
}

$error    = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Lấy dữ liệu
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    } else {
        // 2. Đếm số lần đăng nhập sai trong LOCK_MINUTES phút gần nhất
        $safe_name    = mb_substr($username, 0, 50);
        $lock_minutes = LOCK_MINUTES;

        $stmt = mysqli_prepare($conn,
            "SELECT COUNT(*) AS total FROM login_attempts
             WHERE username = ? AND attempted_at > (NOW() - INTERVAL ? MINUTE)"
        );
        mysqli_stmt_bind_param($stmt, "si", $safe_name, $lock_minutes);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $failed = (int) mysqli_fetch_assoc($result)["total"];
        mysqli_stmt_close($stmt);

        if ($failed >= MAX_ATTEMPTS) {
            // 3. Quá số lần cho phép → chặn luôn, KHÔNG kiểm tra mật khẩu
            $error = "Bạn đã thử quá nhiều lần. Vui lòng thử lại sau " . LOCK_MINUTES . " phút.";
        } else {
            // 4. Tìm user theo username
            $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            // 5. Kiểm tra mật khẩu
            if ($user && password_verify($password, $user["password"])) {
                // 🆕 Đăng nhập đúng → xóa các lần sai cũ của tài khoản này
                $stmt = mysqli_prepare($conn, "DELETE FROM login_attempts WHERE username = ?");
                mysqli_stmt_bind_param($stmt, "s", $safe_name);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id"       => $user["id"],
                    "username" => $user["username"],
                ];

                header("Location: home.php");
                exit;
            }

            // 6. Sai → ghi lại lần thử sai
            db_insert("login_attempts", [
                "username"   => $safe_name,
                "ip_address" => $_SERVER["REMOTE_ADDR"] ?? "",
            ]);

            // Sai username HOẶC sai mật khẩu → cùng một thông báo
            $error = "Tên đăng nhập hoặc mật khẩu không đúng.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>

    <?php if (isset($_GET["registered"])) { ?>
        <p style="color:green">Đăng ký thành công! Mời bạn đăng nhập.</p>
    <?php } ?>

    <?php if (isset($_GET["deleted"])) { ?>
        <p style="color:orange">Tài khoản của bạn đã bị xóa.</p>
    <?php } ?>

    <?php if ($error !== "") { ?>
        <p style="color:red"><?php echo e($error); ?></p>
    <?php } ?>

    <form method="post">
        <p>
            <label>Tên đăng nhập</label><br>
            <input type="text" name="username" value="<?php echo e($username); ?>">
        </p>
        <p>
            <label>Mật khẩu</label><br>
            <input type="password" name="password">
        </p>
        <button type="submit">Đăng nhập</button>
    </form>

    <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
</body>
</html>
