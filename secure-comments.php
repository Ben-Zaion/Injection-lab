<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $_POST['author'] ?? '';
    $body = $_POST['body'] ?? '';

    $stmt = $db->prepare(
        'INSERT INTO comments (author,body,created_at) VALUES (?,?,datetime("now"))'
    );
    $stmt->execute([$author, $body]);

    header('Location: secure-comments.php');
    exit;
}

$comments = $db->query(
    'SELECT author, body, created_at FROM comments ORDER BY id DESC'
)->fetchAll();
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Secure Comments</title>
</head>

<body style="font-family:system-ui;max-width:800px;margin:40px auto">
    <h1>Secure Comments</h1>
    <p>This version escapes untrusted content before placing it into HTML.</p>

    <form method="post">
        <label>Author<br><input name="author" required></label><br><br>
        <label>Comment<br><textarea name="body" required></textarea></label><br><br>
        <button>Post comment</button>
    </form>

    <hr>
    <?php foreach ($comments as $comment): ?>
        <article style="border:1px solid #ddd;padding:12px;margin:12px 0">
            <strong><?= htmlspecialchars($comment['author'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars($comment['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></small>
            <div><?= htmlspecialchars($comment['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        </article>
    <?php endforeach; ?>

    <p><a href="comments.php">Vulnerable version</a> · <a href="index.php">Home</a></p>
</body>

</html>