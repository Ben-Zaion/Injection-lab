<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec('DROP TABLE IF EXISTS users');
$db->exec('DROP TABLE IF EXISTS comments');
$db->exec('DROP TABLE IF EXISTS products');
$db->exec('DROP TABLE IF EXISTS article');
$db->exec('DROP TABLE IF EXISTS staff_users');

$db->exec('CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL
)');
$db->exec('CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    price_cents INTEGER NOT NULL,
    internal_note TEXT NOT NULL
)');
$db->exec('CREATE TABLE article (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    body TEXT NOT NULL
)');
$db->exec('CREATE TABLE staff_users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL
)');

$db->exec('CREATE TABLE comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    author TEXT NOT NULL,
    body TEXT NOT NULL,
    created_at TEXT NOT NULL
)');

$users = [
    ['alice', 'alice123'],
    ['bob', 'bob123'],
    ['admin', '3845']
];

$stmt = $db->prepare('INSERT INTO users (username,password) VALUES (?,?)');
foreach ($users as $user) {
    $stmt->execute($user);
}

$db->exec("INSERT INTO comments (author,body,created_at)
           VALUES ('Alice','Welcome to the local security lab!','2026-08-19 20:00:00')");

$products = [
    ['USB-C Lab Cable', 'A harmless training product.', 1299, 'Supplier: demo-only'],
    ['Security Notebook', 'For documenting your findings.', 899, 'Reorder threshold: 20'],
    ['Sticker Pack', 'Three deliberately cheerful stickers.', 499, 'Artwork license: internal']
];
$stmt = $db->prepare('INSERT INTO products (name,description,price_cents,internal_note) VALUES (?,?,?,?)');
foreach ($products as $product) { $stmt->execute($product); }
$db->exec("INSERT INTO article (title,body) VALUES ('My First Article','This is a fictional article used for the UNION-based SQLi level.')");
$db->exec("INSERT INTO staff_users (username,password) VALUES ('Martin','lab-only-martin-password'),('Nora','lab-only-nora-password')");

$cataloguePath = __DIR__ . '/information_schema.sqlite';
if (file_exists($cataloguePath)) { unlink($cataloguePath); }
$catalogue = new PDO('sqlite:' . $cataloguePath);
$catalogue->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$catalogue->exec('CREATE TABLE tables (table_schema TEXT NOT NULL, table_name TEXT NOT NULL)');
$catalogue->exec('CREATE TABLE columns (table_schema TEXT NOT NULL, table_name TEXT NOT NULL, column_name TEXT NOT NULL)');
$catalogue->exec("INSERT INTO tables VALUES ('sqli_one','article'),('sqli_one','staff_users'),('sqli_three','users'),('sqli_four','users')");
$catalogue->exec("INSERT INTO columns VALUES ('sqli_one','staff_users','id'),('sqli_one','staff_users','username'),('sqli_one','staff_users','password'),('sqli_three','users','id'),('sqli_three','users','username'),('sqli_three','users','password'),('sqli_four','users','id'),('sqli_four','users','username'),('sqli_four','users','password')");

page_start('Lab setup');
echo '<h1>Lab data initialized</h1><p class="lead">The disposable SQLite database now contains fictional accounts, products, articles, and an educational catalogue.</p><div class="warning"><strong>Reset notice:</strong> opening this page resets all lab comments and returns the data to its initial state.</div><p><a href="levels.php">Start the four-level SQLi path</a> · <a href="index.php">Open the original modules</a></p>';
page_end();
?>
