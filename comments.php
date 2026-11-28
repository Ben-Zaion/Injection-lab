<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $_POST['author'] ?? '';
    $body = $_POST['body'] ?? '';

    $stmt = $db->prepare(
        'INSERT INTO comments (author,body,created_at) VALUES (?,?,datetime("now"))'
    );
    $stmt->execute([$author, $body]);

    header('Location: comments.php');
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
    <title>Vulnerable Comments</title>
</head>

<body style="font-family:system-ui;max-width:800px;margin:40px auto">
    <h1>Vulnerable Comments — Stored XSS Lab</h1>
    <p><strong>Intentional vulnerability:</strong> stored comment content is rendered without HTML escaping.</p>

    <form method="post">
        <label>Author<br><input name="author" required></label><br><br>
        <label>Comment<br><textarea name="body" required></textarea></label><br><br>
        <button>Post comment</button>
    </form>

    <hr>
    <?php foreach ($comments as $comment): ?>
        <article style="border:1px solid #ddd;padding:12px;margin:12px 0">
            <strong><?= htmlspecialchars($comment['author'], ENT_QUOTES, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars($comment['created_at'], ENT_QUOTES, 'UTF-8') ?></small>
            <div><?= $comment['body'] ?></div>
        </article>
    <?php endforeach; ?>

    <p><a href="secure-comments.php">See secure version</a> · <a href="index.php">Home</a></p>
</body>

</html>