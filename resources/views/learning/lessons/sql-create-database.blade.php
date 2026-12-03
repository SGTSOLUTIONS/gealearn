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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">One PostgreSQL installation.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">gisdb</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Schema</div>
        <div style="padding: 6px; background: #fff; flex: 1;">city</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Tables</div>
        <div style="padding: 6px; background: #fff; flex: 1;">wards, schools, roads.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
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