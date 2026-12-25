<?php
function is_login() {
    if (isset($_SESSION['is_login']) && $_SESSION['is_login'] == true) {
        return true;
    }
    return false;
}
function user_login() {
    if (is_login() && isset($_SESSION['user_login'])) {
        return $_SESSION['user_login'];
    }
    return false;
}
function get_user_by_remember_token($token){
    $token = escape_string($token);
    $sql = "SELECT * FROM `users` WHERE `remember_token` = '{$token}' LIMIT 1";
    $user = db_fetch_row($sql);
    return $user;
}
function restore_session_from_cookie() {
    if (is_login() || empty($_COOKIE['remember_me'])) {
        return;
    }

    $token = $_COOKIE['remember_me'];
    $user = get_user_by_remember_token($token);                    

    if (is_array($user)) {                       
        $_SESSION['is_login'] = true;
        $_SESSION['user_login'] = $user['username']; 
    }
}
?>