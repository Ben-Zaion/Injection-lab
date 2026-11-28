<?php
$q = $_GET['q'] ?? '';
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Vulnerable Search</title>
</head>

<body style="font-family:system-ui;max-width:800px;margin:40px auto">
    <h1>Vulnerable Search — Reflected XSS Lab</h1>
    <p><strong>Intentional vulnerability:</strong> the search term is inserted into HTML without escaping.</p>
    <form method="get">
        <input name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
        <button>Search</button>
    </form>

    <?php if ($q !== ''): ?>
        <h2>Results for:</h2>
        <div><?= $q ?></div>
    <?php else: ?>
        <p>Enter a search term.</p>
    <?php endif; ?>

    <p><a href="secure-search.php">See secure version</a> · <a href="index.php">Home</a></p>
</body>

</html>