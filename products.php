<?php
require_once __DIR__ . '/db.php';

$id = $_GET['id'] ?? '';
$rows = [];
$query = '';
$error = '';
if ($id !== '') {
    // untrusted value becomes part of SQL syntax.
    $query = "SELECT id, name, description, price_cents FROM products WHERE id = $id";
    try {
        $rows = $db->query($query)->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
require_once __DIR__ . '/bootstrap.php';
page_start('Vulnerable product lookup');
?>
<p class="eyebrow">Challenge 2 · SQL injection</p>
<h1>Vulnerable product lookup</h1>
<p class="lead">This endpoint expects a product ID but places the request value directly into a SQL statement.</p>
<form method="get"><label for="id">Product ID</label><input id="id" name="id" value="<?= h($id) ?>" placeholder="Try 1" required><br><br><button>Look up product</button></form>
<?php if ($query): ?><p class="meta">Query executed:</p><code class="code"><?= h($query) ?></code><?php endif; ?>
<?php if ($error): ?><div class="error"><strong>Database error:</strong> <?= h($error) ?></div><?php endif; ?>
<?php foreach ($rows as $row): ?><article class="comment"><strong><?= h($row['name']) ?></strong> — $<?= number_format($row['price_cents'] / 100, 2) ?><div><?= h($row['description']) ?></div>
    </article><?php endforeach; ?>
<?php if ($id !== '' && !$rows && !$error): ?><p class="meta">No matching product.</p><?php endif; ?>
<section class="task">
    <h2>Exercise</h2>
    <p>First retrieve product <code>1</code>. Then test how an input intended as a number can change the result set. Finally, repeat your test on the <a href="secure-products.php">secure lookup</a>.</p>
</section>
<?php page_end(); ?>