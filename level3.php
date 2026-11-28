<?php
require_once __DIR__ . '/db.php';

@$db->sqliteCreateFunction('database', fn(): string => 'sqli_three', 0);
$username = $_GET['username'] ?? 'admin';
$taken = null;
$query = "SELECT id, username, password FROM users WHERE username = '$username' LIMIT 1";
if (isset($_GET['username'])) {
    try {
        $taken = (bool)$db->query($query)->fetch();
    } catch (PDOException $e) {
        $taken = false;
    }
}
page_start('Level 3: Boolean-blind SQLi');
?>
<p class="eyebrow">Level 3 · boolean-blind SQLi</p>
<h1>Username availability API</h1>
<p class="lead">The response deliberately gives only a binary signal—no database rows or error details.</p>
<form method="get"><label>https://website.local/checkuser?username=</label><input id="username" name="username" value="<?= h($username) ?>"><br><br><button>Check username</button></form>
<p class="meta">SQL query</p><code id="query" class="code"><?= h($query) ?></code><?php if ($taken !== null): ?><p class="result">{&quot;taken&quot;: <?= $taken ? 'true' : 'false' ?>}</p><?php endif; ?>
<section class="task">
    <h2>Goal</h2>
    <p>Confirm that an injected condition can return <code>true</code>. Then use prefix matching with the lab-only <code>database()</code> function to infer <code>sqli_three</code>. The supplied catalogue includes the <code>users</code> table, whose fictional admin password is <code>3845</code>.</p>
</section>
<script>
    const i = document.querySelector('#username'),
        q = document.querySelector('#query');
    i.addEventListener('input', () => q.textContent = "SELECT id, username, password FROM users WHERE username = '" + i.value + "' LIMIT 1")
</script>
<?php page_end(); ?>