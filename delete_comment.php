<?php
include 'db.php';
if(empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin'){ header("Location: login.php"); exit; }
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id > 0){
    $stmt = $pdo->prepare("DELETE FROM comments WHERE comment_id=?");
    $stmt->execute([$id]);
    set_flash("Comment deleted.");
}
header("Location: dashboard.php");
exit;
