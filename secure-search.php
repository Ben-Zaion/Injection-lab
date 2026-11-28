<?php
$q = $_GET['q'] ?? '';
$safeQ = htmlspecialchars($q, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Secure Search</title>
</head>

<body style="font-family:system-ui;max-width:800px;margin:40px auto">
    <h1>Secure Search</h1>
    <p>This version applies HTML output encoding with <code>htmlspecialchars()</code>.</p>
    <form method="get">
        <input name="q" value="<?= $safeQ ?>">
        <button>Search</button>
    </form>

    <?php if ($q !== ''): ?>
        <h2>Results for:</h2>
        <div><?= $safeQ ?></div>
    <?php else: ?>
        <p>Enter a search term.</p>
    <?php endif; ?>

    <p><a href="search.php">Vulnerable version</a> · <a href="index.php">Home</a></p>
</body>

</html>