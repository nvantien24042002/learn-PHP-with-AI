<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/database.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        "httponly" => true,   // JavaScript không đọc được cookie phiên
        "samesite" => "Lax",  // hạn chế gửi cookie từ trang web khác (chống CSRF, bài sau sẽ học)
    ]);
    session_start();
}

db_connect([
    "hostname" => $host,
    "username" => $username,
    "password" => $password,
    "database" => $database,
]);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verify_csrf_token($token)
{
    return is_string($token)
        && isset($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $token);
}
