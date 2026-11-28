<?php
require_once __DIR__ . '/db.php';
@$db->sqliteCreateFunction('database', fn(): string => 'sqli_four', 0);
@$db->sqliteCreateFunction('sleep', function ($seconds): int {
    usleep(min(5, max(0, (int)$seconds)) * 1000000);
    return 1;
}, 1);
$referrer = $_POST['referrer'] ?? '';
$elapsed = null;
$query = "SELECT id, username FROM users WHERE username = '$referrer' LIMIT 1";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $started = microtime(true);
    try {
        $db->query($query)->fetch();
    } catch (PDOException $e) {
    }
    $elapsed = microtime(true) - $started;
}
page_start('Level 4: Timing-blind SQLi');
?>
<p class="eyebrow">Level 4 · timing-blind SQLi</p>
<h1>Referral tracker</h1>
<p class="lead">This local form simulates an untrusted <code>Referer</code> header. The response body is always identical; only its elapsed time is observable.</p>
<form method="post"><label>Simulated Referer header</label><input id="referrer" name="referrer" value="<?= h($referrer) ?>"><br><br><button>Send request</button></form>
<p class="meta">SQL query</p><code id="query" class="code"><?= h($query) ?></code><?php if ($elapsed !== null): ?><p class="result">Request complete. Measured time: <?= number_format($elapsed, 2) ?> seconds.</p><?php endif; ?>
<section class="task">
    <h2>Goal</h2>
    <p>Find the two-column UNION shape, then use the local <code>sleep(3)</code> function only when a predicate is true. Infer the database label <code>sqli_four</code> a character at a time. Delays are capped at three seconds.</p>
</section>
<script>
    const i = document.querySelector('#referrer'),
        q = document.querySelector('#query');
    i.addEventListener('input', () => q.textContent = "SELECT id, username FROM users WHERE username = '" + i.value + "' LIMIT 1")
</script>
<?php page_end(); ?>