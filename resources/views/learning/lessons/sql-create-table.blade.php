<?php
// Topic 9.8: SQL Create Table
$topic_9_8 = <<<'HTML'
<p>CREATE TABLE defines the columns, their types and the rules the data must follow. Using constraints like NOT NULL, UNIQUE, and CHECK ensures that bad data is rejected before it enters the database.</p>

<h3>Learning goals</h3>
<ul>
    <li>Write CREATE TABLE</li>
    <li>Use constraints</li>
    <li>Add a geometry column</li>
    <li>Change, drop and copy tables</li>
</ul>

<h3>Visual Guide: Constraints protect data quality</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">NOT NULL</div>
        <div class="gx-body">A value is required.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">UNIQUE</div>
        <div class="gx-body">No duplicates.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">DEFAULT</div>
        <div class="gx-body">Value used when none is given.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">CHECK</div>
        <div class="gx-body">For example pop &gt;= 0.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; the database rejects bad data &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- create_table.sql</div>
    <div><span style="color:#569cd6;">CREATE TABLE</span> wards (</div>
    <div>&nbsp;&nbsp;ward_id <span style="color:#4ec9b0;">SERIAL</span> <span style="color:#569cd6;">PRIMARY KEY</span>,</div>
    <div>&nbsp;&nbsp;name <span style="color:#4ec9b0;">TEXT</span> <span style="color:#569cd6;">NOT NULL</span>,</div>
    <div>&nbsp;&nbsp;pop <span style="color:#4ec9b0;">INTEGER</span> <span style="color:#569cd6;">DEFAULT</span> <span style="color:#b5cea8;">0</span>,</div>
    <div>&nbsp;&nbsp;geom <span style="color:#4ec9b0;">GEOMETRY</span>(<span style="color:#4ec9b0;">Polygon</span>, <span style="color:#b5cea8;">4326</span>)</div>
    <div>);</div>
</div>

<h3>Changing and copying tables</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">SQL</th>
        </tr>
        <tr><td style="padding:10px;">Add a column</td><td style="padding:10px;"><code>ALTER TABLE wards ADD COLUMN area_ha NUMERIC;</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Remove a table</td><td style="padding:10px;"><code>DROP TABLE wards;</code></td></tr>
        <tr><td style="padding:10px;">Copy a table</td><td style="padding:10px;"><code>CREATE TABLE b AS SELECT * FROM a;</code> add WITH NO DATA for the structure only</td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li>Constraint list: PRIMARY KEY, NOT NULL, UNIQUE, CHECK, DEFAULT and FOREIGN KEY.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Declare the geometry type and SRID in the column definition.</p>
</div>
HTML;
echo $topic_9_8;
?>