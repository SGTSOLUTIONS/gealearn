<?php
// Topic 9.6: Primary Keys and Foreign Keys
$topic_9_6 = <<<'HTML'
<p>A primary key is a column that uniquely identifies each row in a table and can never be duplicated or empty. A foreign key points to a primary key in another table, creating a link that enforces referential integrity.</p>

<h3>Learning goals</h3>
<ul>
    <li>Define a primary key</li>
    <li>Define a foreign key</li>
    <li>Keep links valid</li>
    <li>Use composite keys and SERIAL</li>
</ul>

<h3>Visual Guide: Two kinds of key</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">PRIMARY KEY</div>
        <div class="gx-body">Unique id of a row, e.g. wards.ward_id.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">FOREIGN KEY</div>
        <div class="gx-body">Copy of another table's key, e.g. schools.ward_id.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Unique</div>
        <div class="gx-body">No duplicates, never NULL.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">References</div>
        <div class="gx-body">Value must exist in the parent table.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; keys keep the links valid &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- keys.sql</div>
    <div><span style="color:#569cd6;">CREATE TABLE</span> schools (</div>
    <div>&nbsp;&nbsp;school_id <span style="color:#4ec9b0;">SERIAL</span> <span style="color:#569cd6;">PRIMARY KEY</span>,</div>
    <div>&nbsp;&nbsp;name <span style="color:#4ec9b0;">TEXT</span>,</div>
    <div>&nbsp;&nbsp;ward_id <span style="color:#4ec9b0;">INT</span> <span style="color:#569cd6;">REFERENCES</span> wards(ward_id)</div>
    <div>);</div>
</div>

<h3>Working with keys</h3>
<ul>
    <li>Foreign keys keep links valid: no school can point to a ward that does not exist.</li>
    <li>A table can have several foreign keys, one for each table it links to; a key can use several columns (a composite key).</li>
    <li>SERIAL auto-numbers a column; the modern form is <code>GENERATED ALWAYS AS IDENTITY</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Give every table a primary key; QGIS also needs one to edit a layer.</p>
</div>
HTML;
echo $topic_9_6;
?>