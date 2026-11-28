<?php
require_once __DIR__ . '/db.php';
$id = $_GET['id'] ?? '';
$rows = [];
if ($id !== '') {
    $stmt = $db->prepare('SELECT id, name, description, price_cents FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $rows = $stmt->fetchAll();
}
page_start('Secure product lookup');
?>
<p class="eyebrow">Defense · prepared statements</p>
<h1>Secure product lookup</h1>
<p class="lead">The value is bound to a placeholder, so it cannot change the SQL structure.</p>
<form method="get"><label for="id">Product ID</label><input id="id" name="id" value="<?= h($id) ?>" required><br><br><button>Look up product</button></form>
<code class="code">SELECT id, name, description, price_cents FROM products WHERE id = :id</code>
<?php foreach ($rows as $row): ?><article class="comment"><strong><?= h($row['name']) ?></strong> — $<?= number_format($row['price_cents'] / 100, 2) ?><div><?= h($row['description']) ?></div>
    </article><?php endforeach; ?>
<?php if ($id !== '' && !$rows): ?><p class="meta">No matching product.</p><?php endif; ?><p><a href="products.php">Back to vulnerable lookup</a></p><?php page_end(); ?>