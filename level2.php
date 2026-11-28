<?php
require_once __DIR__ . '/db.php';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$message = '';
$query = "SELECT id, username FROM users WHERE username = '' AND password = '' LIMIT 1";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "SELECT id, username FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
    try {
        $row = $db->query($query)->fetch();
        $message = $row ? 'Login accepted. The query returned a user row.' : 'Login failed. No row was returned.';
    } catch (PDOException $e) {
        $message = 'SQL error: ' . h($e->getMessage());
    }
}
page_start('Level 2: Authentication bypass');
?>
<p class="eyebrow">Level 2 · authentication bypass</p>
<h1>Staff login</h1>
<form method="post"><label>Username</label><input name="username" value="<?= h($username) ?>"><label>Password</label><input name="password" type="password"><br><br><button>Login</button></form>
<p class="meta">SQL query</p><code id="query" class="code"><?= h($query) ?></code><?php if ($message): ?><p class="result"><?= $message ?></p><?php endif; ?>
<section class="task">
    <h2>Goal</h2>
    <p>Use an always-true condition in the username input, then comment out the remaining password predicate. Compare the behavior with <a href="secure-login.php">the prepared-statement version</a>.</p>
</section>
<script>
    const u = document.querySelector('[name=username]'),
        p = document.querySelector('[name=password]'),
        q = document.querySelector('#query');

    function x() {
        q.textContent = "SELECT id, username FROM users WHERE username = '" + u.value + "' AND password = '" + p.value + "' LIMIT 1"
    }
    u.addEventListener('input', x);
    p.addEventListener('input', x)
</script>
<?php page_end(); ?>