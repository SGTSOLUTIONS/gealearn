<?php
// Topic 9.1: Database Fundamentals
$topic_9_1 = <<<'HTML'
<p>A database stores data in an organised way so many people and programs can read, search and update it safely. It is managed by a Database Management System (DBMS), which handles access control and data integrity to keep information consistent.</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what a database is</li>
    <li>Know the job of a DBMS</li>
    <li>Compare databases with files</li>
    <li>Understand a spatial database</li>
</ul>

<h3>Visual Guide: Apps talk to the DBMS, not to the files</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 App / GIS client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">QGIS, Python, web map</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 DBMS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PostgreSQL, MySQL</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">tables stored on disk</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; the DBMS manages access and safety &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- intro.sql</div>
    <div><span style="color:#569cd6;">SELECT</span> name, pop</div>
    <div><span style="color:#569cd6;">FROM</span> wards</div>
    <div><span style="color:#569cd6;">WHERE</span> pop &gt; <span style="color:#b5cea8;">5000</span></div>
    <div><span style="color:#569cd6;">ORDER BY</span> pop <span style="color:#569cd6;">DESC</span>;</div>
</div>

<h3>Files or database?</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Point</th>
            <th style="padding:10px; text-align:left;">Files / Excel</th>
            <th style="padding:10px; text-align:left;">Database</th>
        </tr>
        <tr><td style="padding:10px;">Many users at once</td><td style="padding:10px;">Difficult</td><td style="padding:10px;">Built for it</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Large data</td><td style="padding:10px;">Can become slow</td><td style="padding:10px;">Handles it well</td></tr>
        <tr><td style="padding:10px;">Rules to stop mistakes</td><td style="padding:10px;">Limited</td><td style="padding:10px;">Strong</td></tr>
    </table>
</div>

<h3>Words to know</h3>
<ul>
    <li><strong>Server</strong> – the program that holds and manages the data; <strong>client</strong> – the tool that asks for data, such as QGIS or Python.</li>
    <li><strong>Query</strong> – a request to the database, written in SQL.</li>
    <li><strong>Spatial database</strong> – also stores points, lines and polygons and can query them.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep attributes and geometry in one database so every tool sees the same data.</p>
</div>
HTML;
echo $topic_9_1;
?>