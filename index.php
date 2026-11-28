<?php
require_once __DIR__ . '/bootstrap.php';
page_start('Web Injection Lab');
?>
<p class="eyebrow">PHP + SQLite · local training environment</p>
<h1>Web Injection Lab</h1>
<p class="lead">A disposable, intentionally vulnerable application for recognizing SQL injection and XSS—and seeing the corresponding fixes side by side.</p>
<div class="warning"><strong>Local only.</strong> Bind the server to <code>127.0.0.1</code>; never deploy this project or use real credentials.</div>
<div class="notice"><strong>New guided path:</strong> work through the sequential <a href="levels.php">four-level SQL injection lab</a> for UNION, authentication-bypass, boolean-blind, and timing-blind techniques.</div>
<div class="grid">
    <section class="card"><span class="badge">SQL injection</span>
        <h2>Login bypass</h2>
        <p>See how concatenated credentials alter a query, then retry against prepared statements.</p><a href="login.php">Start challenge →</a>
    </section>
    <section class="card"><span class="badge">SQL injection</span>
        <h2>Product lookup</h2>
        <p>Explore a numeric lookup endpoint and compare the exposed query with its parameterized version.</p><a href="products.php">Start challenge →</a>
    </section>
    <section class="card"><span class="badge">XSS</span>
        <h2>Reflected & stored output</h2>
        <p>Test output encoding in a search page and a small comment board.</p><a href="search.php">Reflected XSS →</a><br><a href="comments.php">Stored XSS →</a>
    </section>
</div>
<section class="panel" style="margin-top:16px">
    <h2>Quick start</h2>
    <ol>
        <li>Open <a href="setup.php">setup.php</a> to create/reset the dummy database.</li>
        <li>Work through a vulnerable page and inspect its displayed query.</li>
        <li>Use the linked secure page to confirm the same input is handled as data.</li>
    </ol>
    <p class="meta">Only fictional data is seeded. Reset returns the lab to a known state.</p>
</section>
<?php page_end(); ?>