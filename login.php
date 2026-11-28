<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // input is concatenated directly into the SQL statement.
    $sql = "SELECT id, username FROM users
            WHERE username = '$username' AND password = '$password'";

    try {
        $row = $db->query($sql)->fetch();

        if ($row) {
            $message = "Login accepted for user: " . h($row['username']);
        } else {
            $message = "Login failed.";
        }
    } catch (PDOException $e) {
        $message = "SQL error: " . h($e->getMessage());
    }
}
page_start('Vulnerable login');
?>
<p class="eyebrow">Challenge 1 · SQL injection</p>
<h1>Vulnerable login</h1>
<p class="lead">The application directly concatenates submitted credentials into its SQL query.</p>
<form method="post">
    <label>Username<br><input name="username" required></label>
    <label>Password<br><input name="password" type="password" required></label><br>
    <button>Login</button>
</form>
<?php if ($sql ?? false): ?><p class="meta">Query executed:</p><code class="code"><?= h($sql) ?></code><?php endif; ?>
<?php if ($message): ?><p class="result"><?= $message ?></p><?php endif; ?>
<section class="task">
    <h2>Exercise</h2>
    <p>Log in as <code>alice</code> with <code>alice123</code>. Next, test an authentication-bypass condition in the username field. Compare the behavior with <a href="secure-login.php">the secure login</a>.</p>
</section>
<?php page_end(); ?>