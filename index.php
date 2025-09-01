<?php
include 'db.php';
$posts = $pdo->query("SELECT p.post_id, p.title, p.content, p.created_at, u.username FROM posts p LEFT JOIN users u ON p.author_id=u.user_id ORDER BY p.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">My Blog</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?=htmlspecialchars($_SESSION['username'])?>)</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h1 class="mb-4 text-center">Latest Posts</h1>

  <div class="row">
    <?php if(empty($posts)): ?>
      <div class="col-12"><div class="alert alert-info">No posts yet. Check dashboard to add one.</div></div>
    <?php endif; ?>

    <?php foreach($posts as $p): ?>
      <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?=htmlspecialchars($p['title'])?></h5>
            <p class="card-text text-truncate" style="max-height:4.5em;"><?=nl2br(htmlspecialchars($p['content']))?></p>
            <p class="mt-auto mb-0 text-muted">By <?=htmlspecialchars($p['username'] ?? 'Unknown')?> — <?=$p['created_at']?></p>
            <a href="post.php?id=<?=$p['post_id']?>" class="btn btn-sm btn-primary mt-3">Read More</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
