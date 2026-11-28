# 🐰 Web Injection Lab
#### `A small playground for learning web security.`

> Learning how vulnerabilities work, understanding why they happen, and exploring how to fix them.

A deliberately vulnerable local web application built with **PHP + SQLite** for hands-on learning and experimentation with common web security vulnerabilities.

This project is part of my personal cybersecurity learning journey — documenting concepts, testing ideas, and learning to think from both the attacker's and developer's perspectives.

---

## `01 / Environment`

**Requirements**

- PHP 8.x
- SQLite
- PDO SQLite extension enabled
- A web browser

**Safety first:** Run this lab only on localhost or another isolated environment you control.

## `02 / Getting Started`

Clone or download this repository, then navigate to the project directory.

**Start the local PHP server:**

```bash
php -S 127.0.0.1:8000
```

**Initialize the database:**

Open the following URL in your browser:

```text
http://127.0.0.1:8000/setup.php
```

**Enter the lab:**

```text
http://127.0.0.1:8000/
```

You're ready to explore.

---

## `03 / Lab Modules`

Four intentionally vulnerable modules, each paired with a secure implementation.

### 01. SQL Injection — Authentication

**Files:** `login.php` · `secure-login.php`

- Explore how unsafe SQL query construction can affect authentication.
- Understand how user input can alter SQL query logic.
- Compare vulnerable queries with prepared statements.

### 02. SQL Injection — Product Lookup

**Files:** `products.php` · `secure-products.php`

- Examine unsafe handling of numeric product IDs.
- Understand the risks of directly interpolating request parameters into SQL.
- Compare vulnerable and parameterized queries.

### 03. Reflected XSS — Search

**Files:** `search.php` · `secure-search.php`

- Understand how untrusted input can become executable browser content.
- Explore reflected Cross-Site Scripting (XSS).
- Learn the importance of context-aware output encoding.

### 04. Stored XSS — Comments

**Files:** `comments.php` · `secure-comments.php`

- Understand how user-submitted content is stored and displayed.
- Explore the risks of rendering untrusted database content.
- Compare vulnerable output handling with properly escaped output.

---

## `04 / Learning Objectives`

| Topic | Focus |
|---|---|
| SQL Injection | Query manipulation and unsafe input handling |
| Prepared Statements | Parameterized SQL queries |
| Reflected XSS | Untrusted request data |
| Stored XSS | Persistent untrusted content |
| HTML Escaping | Safe output rendering |

**My approach:** Don't just test whether something works. Understand why it works, identify the underlying weakness, and learn how to prevent it.

---

## `05 / Reset Environment`

Need a fresh start?

Visit:

```text
http://127.0.0.1:8000/setup.php
```

The setup script recreates the database with its initial fictional data.

---

## `06 / Security Notice`

**This application is intentionally vulnerable.**

- Do not deploy it to the public internet.
- Do not enter real credentials or sensitive information.
- Do not connect it to a production database.
- Keep the PHP development server bound to `127.0.0.1`.
- Use only fictional data in this environment.

This project is intended exclusively for educational purposes and authorized local security testing.

---

## `07 / Learning Log`

This repository is a work in progress.

I'm using it to document my experiments, improve my understanding of web vulnerabilities, and build stronger foundations in application security.

---

<div align="center">

**BEN ZAION**

🐰
</div>