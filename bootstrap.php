<?php

declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function lab_ready(): bool
{
    return file_exists(__DIR__ . '/database.sqlite');
}

function require_lab_database(): void
{
    if (!lab_ready()) {
        header('Location: setup.php');
        exit;
    }
}

function page_start(string $title): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body><main>';
    echo '<nav class="nav"><a href="index.php">Lab home</a><a href="login.php">Vulnerable login</a><a href="products.php">Product lookup</a><a href="comments.php">Comments/XSS</a><a href="setup.php">Reset data</a></nav>';
}

function page_end(): void
{
    echo '</main></body></html>';
}
