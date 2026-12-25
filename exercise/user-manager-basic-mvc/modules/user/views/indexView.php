<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
    <?php if (isset($error['login'])) { echo $error['login']; } ?>
    <form action="" method="post">
        <label>Username:</label>
        <input type="text" name="username" value="<?php if (isset($_POST['username'])) { echo htmlspecialchars($_POST['username']); } ?>"><br>
        <?php if (isset($error['username'])) { echo $error['username']; } ?> <br>
        <label>Password:</label>
        <input type="password" name="password"><br>
        <?php if (isset($error['password'])) { echo $error['password']; } ?><br>
        <label>Remember me:</label>
        <input type="checkbox" name="remember_me"><br>
        <input type="submit" value="Đăng nhập">
    </form>
</body>
</html>