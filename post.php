<?php
include 'db.php';
$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($post_id <= 0) { echo "Invalid post"; exit; }

$stmt = $pdo->prepare("SELECT p.*, u.username FROM posts p LEFT JOIN users u ON p.author_id = u.user_id WHERE p.post_id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if(!$post){ echo "Post not found"; exit; }

// إضافة تعليق
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])){
    $username = trim($_POST['username']);
    $comment_text = trim($_POST['comment_text']);
    if($username === '' || $comment_text === ''){
        set_flash("Please fill all comment fields.");
        header("Location: post.php?id=".$post_id);
        exit;
    }
    // user exists?
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $u = $stmt->fetch();
    if(!$u){
        $stmt = $pdo->prepare("INSERT INTO users (username, role) VALUES (?, 'User')");
        $stmt->execute([$username]);
        $user_id = $pdo->lastInsertId();
    } else {
        $user_id = $u['user_id'];
    }
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment_text) VALUES (?, ?, ?)");
    $stmt->execute([$post_id, $user_id, $comment_text]);
    set_flash("Comment added.");
    header("Location: post.php?id=".$post_id);
    exit;
}

// جلب التعليقات
$comments = $pdo->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.user_id WHERE c.post_id = ? ORDER BY c.created_at DESC");
$comments->execute([$post_id]);
$comments = $comments->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($post['title'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">My Blog</a>
    <div class="ms-auto">
      <?php if(!empty($_SESSION['user_id'])): ?>
        <a class="btn btn-sm btn-light" href="dashboard.php">Dashboard</a>
      <?php else: ?>
        <a class="btn btn-sm btn-light" href="login.php">Admin Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container my-5">
  <?php if($msg = get_flash()): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>

  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h2><?=htmlspecialchars($post['title'])?></h2>
      <p class="text-muted">By <?=htmlspecialchars($post['username'] ?? 'Unknown')?> — <?=$post['created_at']?></p>
      <div class="mb-3"><?=nl2br(htmlspecialchars($post['content']))?></div>
    </div>
  </div>

  <h4>Comments</h4>
  <?php if(empty($comments)): ?>
    <div class="alert alert-secondary">No comments yet.</div>
  <?php endif; ?>
  <?php foreach($comments as $c): ?>
    <div class="card mb-2">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div><strong><?=htmlspecialchars($c['username'])?></strong> <small class="text-muted"><?=$c['created_at']?></small></div>
          <?php if(!empty($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?>
            <div><a href="delete_comment.php?id=<?=$c['comment_id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete comment?')">Delete</a></div>
          <?php endif; ?>
        </div>
        <div class="mt-2"><?=nl2br(htmlspecialchars($c['comment_text']))?></div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="card mt-4">
    <div class="card-body">
      <h5>Add a comment</h5>
      <form method="post">
        <div class="mb-2">
          <input class="form-control" name="username" placeholder="Your name" required>
        </div>
        <div class="mb-2">
          <textarea class="form-control" name="comment_text" rows="4" required></textarea>
        </div>
        <button class="btn btn-primary" name="add_comment">Post Comment</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
