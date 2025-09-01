<?php
include 'db.php';
if(empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin'){ header("Location: login.php"); exit; }

$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($post_id <= 0){ die("Invalid post id"); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, updated_at=NOW() WHERE post_id=?");
    $stmt->execute([$title, $content, $post_id]);
    set_flash("Post updated.");
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE post_id=?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if(!$post) die("Not found");
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Edit</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3>Edit Post</h3>
  <form method="post">
    <div class="mb-2"><input class="form-control" name="title" value="<?=htmlspecialchars($post['title'])?>" required></div>
    <div class="mb-2"><textarea class="form-control" name="content" rows="8" required><?=htmlspecialchars($post['content'])?></textarea></div>
    <button class="btn btn-primary">Save</button>
    <a class="btn btn-secondary" href="dashboard.php">Cancel</a>
  </form>
</div>
</body>
</html>
