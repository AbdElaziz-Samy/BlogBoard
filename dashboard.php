<?php
include 'db.php';
if(empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin'){
    header("Location: login.php");
    exit;
}

// Add post
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if($title && $content){
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $_SESSION['user_id']]);
        set_flash("Post added.");
        header("Location: dashboard.php");
        exit;
    } else {
        set_flash("Fill all fields.");
    }
}

// Fetch posts and comments
$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
$comments = $pdo->query("SELECT c.comment_id, c.comment_text, c.created_at, u.username, p.title FROM comments c JOIN users u ON c.user_id=u.user_id JOIN posts p ON c.post_id=p.post_id ORDER BY c.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">My Blog</a>
    <div class="ms-auto">
      <span class="text-light me-3">Hi, <?=htmlspecialchars($_SESSION['username'])?></span>
      <a class="btn btn-sm btn-light" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <?php if($msg = get_flash()): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>

  <div class="card mb-4">
    <div class="card-header">Add New Post</div>
    <div class="card-body">
      <form method="post">
        <div class="mb-2"><input class="form-control" name="title" placeholder="Title" required></div>
        <div class="mb-2"><textarea class="form-control" name="content" rows="6" required></textarea></div>
        <button class="btn btn-success" name="add_post">Add Post</button>
      </form>
    </div>
  </div>

  <h3>Posts</h3>
  <?php foreach($posts as $p): ?>
    <div class="card mb-2">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-1"><?=htmlspecialchars($p['title'])?></h5>
          <small class="text-muted"><?=$p['created_at']?></small>
        </div>
        <div>
          <a class="btn btn-warning btn-sm" href="edit.php?id=<?=$p['post_id']?>">Edit</a>
          <a class="btn btn-danger btn-sm" href="delete.php?id=<?=$p['post_id']?>" onclick="return confirm('Delete post?')">Delete</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <h3 class="mt-4">Comments</h3>
  <?php foreach($comments as $c): ?>
    <div class="card mb-2">
      <div class="card-body d-flex justify-content-between">
        <div>
          <strong><?=htmlspecialchars($c['username'])?></strong> on <em><?=htmlspecialchars($c['title'])?></em><br>
          <?=nl2br(htmlspecialchars($c['comment_text']))?>
          <div class="text-muted small"><?=$c['created_at']?></div>
        </div>
        <div>
          <a class="btn btn-sm btn-danger" href="delete_comment.php?id=<?=$c['comment_id']?>" onclick="return confirm('Delete comment?')">Delete</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

</div>
</body>
</html>
