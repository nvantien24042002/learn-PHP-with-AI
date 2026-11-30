<?php
require_once __DIR__ . "/db/bootstrap.php";

$errors  = [];
$name    = "";
$content = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Lấy dữ liệu
    $name    = trim($_POST["name"] ?? "");
    $content = trim($_POST["content"] ?? "");

    // 2. Validate
    if ($name === "") {
        $errors["name"] = "Vui lòng nhập tên.";
    } elseif (mb_strlen($name) > 50) {
        $errors["name"] = "Tên tối đa 50 ký tự.";
    }

    if ($content === "") {
        $errors["content"] = "Vui lòng nhập lời nhắn.";
    } elseif (mb_strlen($content) > 1000) {
        $errors["content"] = "Lời nhắn tối đa 1000 ký tự.";
    }

    // 3. Lưu vào database
    if (empty($errors)) {
        db_insert("messages", [
            "name"    => $name,
            "content" => $content,
        ]);

        // 4. Chuyển hướng về chính trang này
        header("Location: index.php?sent=1");
        exit;
    }
}
$messages = db_fetch_array("SELECT id, name, content, created_at FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sổ lưu bút</title>
</head>
<body>
    <h1>📖 Sổ lưu bút</h1>
    <?php if (isset($_GET["sent"])) { ?>
        <p style="color:green">Cảm ơn bạn đã để lại lời nhắn!</p>
    <?php } ?>
    <form method="post">
        <p>
            <label>Tên của bạn</label><br>
            <input type="text" name="name" value="<?php echo e($name); ?>">
            <?php if (isset($errors["name"])) { ?>
                <br><span style="color:red"><?php echo e($errors["name"]); ?></span>
            <?php } ?>
        </p>
        <p>
            <label>Lời nhắn</label><br>
            <textarea name="content" rows="4" cols="50"><?php echo e($content); ?></textarea>
            <?php if (isset($errors["content"])) { ?>
                <br><span style="color:red"><?php echo e($errors["content"]); ?></span>
            <?php } ?>
        </p>
        <button type="submit">Gửi lời nhắn</button>
    </form>

    <hr>
    <h2>Lời nhắn</h2>
    <?php if (empty($messages)) { ?>
    <p>Chưa có lời nhắn nào. Hãy là người đầu tiên!</p>
    <?php } else { ?>
        <?php foreach ($messages as $row) { ?>
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
                <strong><?php echo e($row["name"]); ?></strong>
                <small>(<?php echo $row["created_at"]; ?>)</small>
                <p><?php echo nl2br(e($row["content"])); ?></p>
            </div>
        <?php } ?>
    <?php } ?>

</body>
</html>