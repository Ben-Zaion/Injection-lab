<?php
require_once __DIR__ . '/bootstrap.php';
page_start('Four-level SQL injection path');
?>
<p class="eyebrow">Guided SQL injection path</p>
<h1>Four local lab levels</h1>
<p class="lead">Each level uses only dummy data. SQLite differs from MySQL, so this lab provides a fictional <code>information_schema</code> catalogue and a lab-only <code>database()</code> function to preserve the learning flow.</p>
<div class="grid">
    <section class="card"><span class="badge">Level 1</span>
        <h2>UNION-based SQLi</h2>
        <p>Determine a column count, make the output visible, then query the training catalogue.</p><a href="level1.php">Open level 1 →</a>
    </section>
    <section class="card"><span class="badge">Level 2</span>
        <h2>Authentication bypass</h2>
        <p>Change a login condition to see how a query returns a row without a valid password.</p><a href="level2.php">Open level 2 →</a>
    </section>
    <section class="card"><span class="badge">Level 3</span>
        <h2>Boolean-blind SQLi</h2>
        <p>Use only the true/false response to ask the database a question.</p><a href="level3.php">Open level 3 →</a>
    </section>
    <section class="card"><span class="badge">Level 4</span>
        <h2>Timing-blind SQLi</h2>
        <p>Use a local, capped delay as the only observable signal.</p><a href="level4.php">Open level 4 →</a>
    </section>
</div>
<div class="warning"><strong>Practice boundary:</strong> these techniques are for this localhost training app and authorized systems only.</div>
<?php page_end(); ?>