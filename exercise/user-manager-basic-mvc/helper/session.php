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
?>