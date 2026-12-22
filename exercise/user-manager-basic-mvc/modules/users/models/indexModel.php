<?php
function check_login($username, $password) {
    $username = escape_string($username);
    $sql = "SELECT * FROM `users` WHERE `username` = '{$username}'";
    $user = db_fetch_row($sql);
    if ($user == NULL) {
        return FALSE
    }
    return password_verify($password, $user['password']);
}
?>