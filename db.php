<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_lab_database();

$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// The separate, fictional catalogue lets this SQLite-only lab demonstrate the
// information_schema-style queries used in many SQLi tutorials.
$catalogue = __DIR__ . '/information_schema.sqlite';
if (file_exists($catalogue)) {
    $db->exec('ATTACH DATABASE ' . $db->quote($catalogue) . ' AS information_schema');
}
