<?php
require_once __DIR__ . '/db.php';
@$db->sqliteCreateFunction('database', fn(): string => 'sqli_one', 0);
$id = $_GET['id'] ?? '1';
$rows = [];
$error = '';
$query = "SELECT id, title, body FROM article WHERE id = $id";
try {
    $rows = $db->query($query)->fetchAll();
} catch (PDOException $e) {
    $error = $e->getMessage();
}
page_start('Level 1: UNION SQLi');
?>
<p class="eyebrow">Level 1 · in-band UNION SQLi</p>
<h1>Article viewer</h1>
<p class="lead">The application renders every selected article column. Query preview updates as you type.</p>
<form method="get"><label for="id">https://website.local/article?id=</label><input id="id" name="id" value="<?= h($id) ?>"><br><br><button>Load article</button></form>
<p class="meta">SQL query</p><code id="query" class="code"><?= h($query) ?></code>
<?php if ($error): ?><p class="error">SQL error: <?= h($error) ?></p><?php endif; ?>
<?php foreach ($rows as $row): ?><article class="comment"><strong><?= h((string)$row['id']) ?> · <?= h($row['title']) ?></strong>
        <div><?= h($row['body']) ?></div>
    </article><?php endforeach; ?>
<section class="task">
    <h2>Goal</h2>
    <ol>
        <li>Determine the three-column count by trying a UNION with 1, then 2, then 3 values.</li>
        <li>Use an ID that returns no original article so your UNION row is visible.</li>
        <li>Use <code>database()</code> to identify the level database (<code>sqli_one</code>).</li>
        <li>Query the supplied <code>information_schema.tables</code> and <code>information_schema.columns</code> catalogue, then retrieve the fictional <code>staff_users</code> records.</li>
    </ol>
    <p class="meta">SQLite equivalent: use <code>group_concat(value, '&lt;br&gt;')</code>; it does not support MySQL’s <code>SEPARATOR</code> clause.</p>
</section>
<script>
    const i = document.querySelector('#id'),
        q = document.querySelector('#query');
    i.addEventListener('input', () => q.textContent = 'SELECT id, title, body FROM article WHERE id = ' + i.value)
</script>
<?php page_end(); ?>