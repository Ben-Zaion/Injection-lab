# Web Injection Lab — PHP + SQLite

An intentionally vulnerable local web-security lab for learning SQL injection and XSS safely.

## Requirements
- PHP 8.x with SQLite/PDO SQLite enabled
- A browser
- Run this lab only on localhost or another isolated environment you control.

## Run

From this directory:

```bash
php -S 127.0.0.1:8000
```

Then open:

http://127.0.0.1:8000/setup.php

After setup, open:

http://127.0.0.1:8000/

## Lab modules

1. SQL Injection — `/login.php`
   - The login query intentionally concatenates input into SQL.
   - Compare it with `/secure-login.php`, which uses a prepared statement.

2. SQL Injection — `/products.php`
   - A numeric product-ID lookup directly interpolates the request value.
   - Compare it with `/secure-products.php`.

3. Reflected XSS — `/search.php`
   - Search input is intentionally rendered without HTML escaping.
   - Compare it with `/secure-search.php`.

4. Stored XSS — `/comments.php`
   - Comments are intentionally stored and displayed without escaping.
   - Compare it with `/secure-comments.php`.

The secure pages demonstrate the corresponding defensive fix.

## Reset

Open `/setup.php` again. It recreates the database with its initial fictional data.

## Important

This application is deliberately insecure. Do not deploy it to the public internet, put real credentials into it, or connect it to a production database. Keep the PHP server bound to `127.0.0.1`.

*Ben Zaion.* 🐰