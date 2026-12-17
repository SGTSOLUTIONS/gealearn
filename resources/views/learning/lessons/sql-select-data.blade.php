<?php
// Topic 9.10: SQL Select Data
$topic_9_10 = <<<'HTML'
<p>SELECT reads data from one or more tables and returns the result as rows. You can choose specific columns, sort and limit the results, use aggregate functions to summarise data, and group rows to find patterns.</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose columns</li>
    <li>Sort and limit rows</li>
    <li>Use aggregates and GROUP BY</li>
    <li>Rename columns</li>
</ul>

<h3>Visual Guide: The order the database reads a query</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">FROM</div>
        <div class="gx-body">Which table.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">WHERE</div>
        <div class="gx-body">Which rows.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">GROUP BY</div>
        <div class="gx-body">Which groups.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">SELECT</div>
        <div class="gx-body">Which columns.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">ORDER BY / LIMIT</div>
        <div class="gx-body">Sort and trim.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; not the order you write it &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- select.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> name, pop</div>
    <div><span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">ORDER BY</span> pop <span style="color:#569cd6;">DESC</span></div>
    <div><span style="color:#569cd6;">LIMIT</span> <span style="color:#b5cea8;">5</span>;</div>
    <div style="margin-top:6px;"><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">COUNT</span>(*), <span style="color:#dcdcaa;">AVG</span>(pop)</div>
    <div><span style="color:#569cd6;">FROM</span> wards;</div>
</div>

<h3>Clauses and tools</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">SQL</th>
        </tr>
        <tr><td style="padding:10px;">Choose columns</td><td style="padding:10px;"><code>SELECT name, pop</code> (a star means all columns: avoid it on big tables)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Sort and limit</td><td style="padding:10px;"><code>ORDER BY pop DESC</code> and <code>LIMIT 10</code></td></tr>
        <tr><td style="padding:10px;">Aggregate and group</td><td style="padding:10px;">COUNT, SUM, AVG, MIN, MAX with <code>GROUP BY type</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Rename</td><td style="padding:10px;"><code>AS: SELECT pop AS population</code></td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Select only the columns you need; geometry columns are heavy.</p>
</div>
HTML;
echo $topic_9_10;
?>