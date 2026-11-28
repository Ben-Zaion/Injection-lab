<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // prepared statement keeps data separate from SQL code.
    $stmt = $db->prepare(
        'SELECT id, username FROM users WHERE username = :username AND password = :password'
    );
    $stmt->execute([
        ':username' => $username,
        ':password' => $password
    ]);

    $row = $stmt->fetch();
    $message = $row
        ? "Login accepted for user: " . htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8')
        : "Login failed.";
}
page_start('Secure login');
?>
<p class="eyebrow">Defense · prepared statements</p>
<h1>Secure login</h1>
<p class="lead">Bound parameters keep the input separate from the SQL instruction.</p>
<form method="post">
    <label>Username<br><input name="username" required></label>
    <label>Password<br><input name="password" type="password" required></label><br>
    <button>Login</button>
</form>
<code class="code">SELECT id, username FROM users WHERE username = :username AND password = :password</code>
<?php if ($message): ?><p class="result"><?= $message ?></p><?php endif; ?><p><a href="login.php">Back to vulnerable login</a></p><?php page_end(); ?>