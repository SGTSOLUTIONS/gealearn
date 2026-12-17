<?php
// Topic 9.7: SQL Create Database
$topic_9_7 = <<<'HTML'
<p>A database is the container for your tables; schemas group tables inside it. Creating a database and connecting to it are the first steps before defining any tables or loading data.</p>

<h3>Learning goals</h3>
<ul>
    <li>Create a database and a schema</li>
    <li>Connect to a database</li>
    <li>Delete a database safely</li>
    <li>Pick a tool</li>
</ul>

<h3>Visual Guide: Server > database > schema > tables</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Server</div>
        <div class="gx-body">One PostgreSQL installation.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Database</div>
        <div class="gx-body">gisdb</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Schema</div>
        <div class="gx-body">city</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Tables</div>
        <div class="gx-body">wards, schools, roads.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; one database per project &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- create_db.sql</div>
    <div><span style="color:#569cd6;">CREATE DATABASE</span> gisdb;</div>
    <div style="color:#6a9955; margin-top:6px;">-- in psql: connect to it</div>
    <div><span style="color:#dcdcaa;">\c</span> gisdb</div>
    <div><span style="color:#569cd6;">CREATE SCHEMA</span> city;</div>
</div>

<h3>Common tasks</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Task</th>
            <th style="padding:10px; text-align:left;">How</th>
        </tr>
        <tr><td style="padding:10px;">Connect</td><td style="padding:10px;"><code>\c gisdb</code> in psql, or choose it in pgAdmin or QGIS</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Create a schema</td><td style="padding:10px;"><code>CREATE SCHEMA city;</code></td></tr>
        <tr><td style="padding:10px;">Delete a database</td><td style="padding:10px;"><code>DROP DATABASE gisdb;</code> it is permanent, so take a backup first</td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li>In MySQL, database and schema mean the same thing.</li>
    <li>Tools: psql, pgAdmin, DBeaver or the QGIS DB Manager.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Create one database per project and use schemas to group related tables.</p>
</div>
HTML;
echo $topic_9_7;
?>