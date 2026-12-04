<?php
// Topic 9.17: PostGIS Installation
$topic_9_17 = <<<'HTML'
<p>PostGIS is an extension that adds spatial data types, indexes and functions to PostgreSQL. After installing PostgreSQL, enable PostGIS in each spatial database with CREATE EXTENSION.</p>

<h3>Learning goals</h3>
<ul>
    <li>Install PostGIS</li>
    <li>Enable the extension</li>
    <li>Check the version</li>
    <li>Know platform notes</li>
</ul>

<h3>Visual Guide: Installation steps</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Install PostgreSQL</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Server and client tools.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Install PostGIS</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Via package manager or installer.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Enable extension</div>
        <div style="padding: 6px; background: #fff; flex: 1;">CREATE EXTENSION postgis;</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Verify</div>
        <div style="padding: 6px; background: #fff; flex: 1;">SELECT PostGIS_Version();</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- enable_postgis.sql</div>
    <div><span style="color:#569cd6;">CREATE EXTENSION IF NOT EXISTS</span> postgis;</div>
    <div><span style="color:#569cd6;">SELECT</span> <span style="color:#dcdcaa;">PostGIS_Version</span>();</div>
</div>

<h3>Platform notes</h3>
<table style="border-collapse: collapse; width: 100%; font-size: 12px; margin: 15px 0;">
    <tr style="background:#282A35; color:#fff;"><th style="padding:6px; border:1px solid #ddd; text-align:left;">Platform</th><th style="padding:6px; border:1px solid #ddd; text-align:left;">Common install</th></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Windows</td><td style="padding:6px; border:1px solid #ddd;">PostgreSQL installer includes PostGIS option (Stack Builder).</td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Ubuntu</td><td style="padding:6px; border:1px solid #ddd;"><code>sudo apt install postgis postgresql-16-postgis-3</code></td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">macOS</td><td style="padding:6px; border:1px solid #ddd;">Postgres.app or Homebrew.</td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Linux</td><td style="padding:6px; border:1px solid #ddd;">Install the postgis package that matches your PostgreSQL version</td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Each database</td><td style="padding:6px; border:1px solid #ddd;">CREATE EXTENSION postgis; once in every database</td></tr>
    <tr><td style="padding:6px; border:1px solid #ddd;">Other extensions</td><td style="padding:6px; border:1px solid #ddd;">postgis_raster and postgis_topology add raster and topology</td></tr>
</table>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Enable PostGIS in every new spatial database; it must be created once per database, not once per server.</p>
</div>
HTML;
echo $topic_9_17;
?>