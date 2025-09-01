<?php
session_start();

// DB config — عدّل لو اسم المستخدم/الباسورد مختلف عندك
$host = "localhost";
$dbname = "blog_system";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

// بسيطة للعرض السريع للرسائل (flash)
function set_flash($msg) {
    $_SESSION['flash'] = $msg;
}
function get_flash() {
    if(isset($_SESSION['flash'])) {
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $m;
    }
    return null;
}
