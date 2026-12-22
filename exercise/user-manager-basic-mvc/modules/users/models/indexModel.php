<?php
function check_login($username, $password) {
    $username = escape_string($username);
    $sql = "SELECT * FROM `users` WHERE `username` = '{$username}'";
    $user = db_fetch_row($sql);
    if ($user == NULL) {
        return FALSE;
    }
    return password_verify($password, $user['password']);
}

function get_user_by_username($username){
    $username = escape_string($username);
    $sql = "SELECT * FROM `users` WHERE `username` = '{$username}'";
    $user = db_fetch_row($sql);
    if ($user == NULL) {
        return FALSE;
    }
    return $user;
}
function set_remember_token($user_id,$token){
    $user_id = (int) $user_id;
    $data = [
        'remember_token' => $token,
    ];
    return db_update('users', $data, "`id` = {$user_id}");
}
function get_user_by_remember_token($token){
    $token = escape_string($token);
    $sql = "SELECT * FROM `users` WHERE `remember_token` = '{$token}' LIMIT 1";
    $user = db_fetch_row($sql);
    return $user;
}
function clear_remember_token($user_id){
    $user_id = (int) $user_id;
    $data = [
        'remember_token' => NULL,
    ];
    return db_update('users', $data, "`id` = {$user_id}");
}
?>