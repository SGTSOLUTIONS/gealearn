<?php
// Topic 9.13: SQL Update and Delete
$topic_9_13 = <<<'HTML'
<p>UPDATE changes existing rows; DELETE removes them. Always limit them with WHERE to avoid accidentally modifying or deleting the entire table.</p>

<h3>Learning goals</h3>
<ul>
    <li>Write UPDATE and DELETE</li>
    <li>Use a transaction</li>
    <li>Undo a mistake</li>
    <li>Change a geometry SRID</li>
</ul>

<h3>Visual Guide: Change data safely</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">BEGIN</div>
        <div class="gx-body">Start a transaction.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">UPDATE / DELETE</div>
        <div class="gx-body">Always with WHERE.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Check</div>
        <div class="gx-body">SELECT the result.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">COMMIT or ROLLBACK</div>
        <div class="gx-body">Keep or undo.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; limit changes with WHERE &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- update_delete.sql</div>
    <div><span style="color:#569cd6;">BEGIN</span>;</div>
    <div><span style="color:#569cd6;">UPDATE</span> wards <span style="color:#569cd6;">SET</span> pop = <span style="color:#b5cea8;">5600</span> <span style="color:#569cd6;">WHERE</span> ward_id = <span style="color:#b5cea8;">1</span>;</div>
    <div><span style="color:#569cd6;">DELETE FROM</span> wards <span style="color:#569cd6;">WHERE</span> ward_id = <span style="color:#b5cea8;">99</span>;</div>
    <div><span style="color:#569cd6;">COMMIT</span>;</div>
</div>

<h3>Syntax and recovery</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">SQL</th>
        </tr>
        <tr><td style="padding:10px;">Update</td><td style="padding:10px;"><code>UPDATE t SET col = value WHERE ...;</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Delete</td><td style="padding:10px;"><code>DELETE FROM t WHERE ...;</code></td></tr>
        <tr><td style="padding:10px;">Empty a table fast</td><td style="padding:10px;"><code>TRUNCATE TABLE t;</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Change a geometry SRID</td><td style="padding:10px;"><code>ALTER TABLE ... ALTER COLUMN geom TYPE geometry(Polygon,32644) USING ST_Transform(geom,32644);</code></td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li>Forget WHERE and every row in the table is changed.</li>
    <li>ROLLBACK before COMMIT undoes the work; afterwards restore a backup.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run the WHERE as a SELECT first to see which rows will change.</p>
</div>
HTML;
echo $topic_9_13;
?>