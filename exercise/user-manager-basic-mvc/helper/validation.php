<?php
function is_username($username) {
    $pattern = "/^[A-Za-z0-9_\.]{6,32}$/";
    return (bool) preg_match($pattern, $username);
}

function is_password($password) {
    $pattern = "/^([A-Z]){1}([\w_\.!@#$%^&*()]+){5,31}$/";
    return (bool) preg_match($pattern, $password);
}
?>