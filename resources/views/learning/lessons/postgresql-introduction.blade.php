<?php
// Topic 9.16: PostgreSQL Introduction
$topic_9_16 = <<<'HTML'
<p>PostgreSQL is a powerful, open-source object-relational database system with strong support for spatial data through the PostGIS extension. It is highly extensible and handles complex queries and large datasets well.</p>

<h3>Learning goals</h3>
<ul>
    <li>Know what PostgreSQL is</li>
    <li>Understand its features</li>
    <li>Know why it is used for GIS</li>
    <li>Connect to it</li>
</ul>

<h3>Visual Guide: PostgreSQL architecture</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">pgAdmin, QGIS, psql.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">PostgreSQL Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Processes queries.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">PostGIS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Spatial extension.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Stores tables &amp; geometry.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; client-server architecture &rarr;
</div>

<h3>Commands</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- connect to psql</div>
    <div><span style="color:#dcdcaa;">psql</span> -U postgres -d gisdb</div>
    <div style="color:#6a9955; margin-top:6px;">-- check version</div>
    <div><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">version</span>();</div>
</div>

<h3>Key features</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Feature</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Open source</td><td style="padding:10px;">Free to use and modify</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">ACID compliant</td><td style="padding:10px;">Reliable transactions</td></tr>
        <tr><td style="padding:10px;">Extensible</td><td style="padding:10px;">Add PostGIS for spatial data</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Advanced indexing</td><td style="padding:10px;">B-tree, GiST, SP-GiST, etc.</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use PostgreSQL with PostGIS for any serious GIS project requiring advanced spatial analysis.</p>
</div>
HTML;
echo $topic_9_16;
?>