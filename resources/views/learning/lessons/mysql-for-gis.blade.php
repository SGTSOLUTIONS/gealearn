<?php
// Topic 9.15: MySQL for GIS
$topic_9_15 = <<<'HTML'
<p>MySQL can store and query spatial data too, with a smaller feature set than PostGIS. It uses similar spatial functions but has some specific quirks like the axis-order trap.</p>

<h3>Learning goals</h3>
<ul>
    <li>Create a spatial table in MySQL</li>
    <li>Index geometry</li>
    <li>Avoid the axis-order trap</li>
    <li>Choose MySQL or PostGIS</li>
</ul>

<h3>Visual Guide: Spatial support in MySQL</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Types</div>
        <div style="padding: 6px; background: #fff; flex: 1;">POINT, LINESTRING, POLYGON.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Functions</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ST_Distance, ST_Contains.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">SPATIAL INDEX.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Engine</div>
        <div style="padding: 6px; background: #fff; flex: 1;">InnoDB.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; spatial support in MySQL &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- mysql_spatial.sql</div>
    <div><span style="color:#569cd6;">CREATE TABLE</span> places (</div>
    <div>&nbsp;&nbsp;id <span style="color:#4ec9b0;">INT</span> <span style="color:#569cd6;">AUTO_INCREMENT PRIMARY KEY</span>,</div>
    <div>&nbsp;&nbsp;name <span style="color:#4ec9b0;">VARCHAR</span>(<span style="color:#b5cea8;">50</span>),</div>
    <div>&nbsp;&nbsp;geom <span style="color:#4ec9b0;">POINT NOT NULL SRID</span> <span style="color:#b5cea8;">4326</span>,</div>
    <div>&nbsp;&nbsp;<span style="color:#569cd6;">SPATIAL INDEX</span> (geom)</div>
    <div>);</div>
</div>

<h3>MySQL notes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Topic</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Axis-order trap</td><td style="padding:10px;">MySQL 8 reads SRID 4326 as lat, lon; use the axis-order=long-lat option for lon, lat</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Distance in metres</td><td style="padding:10px;"><code>ST_Distance_Sphere(p1, p2)</code> returns metres on a sphere</td></tr>
        <tr><td style="padding:10px;">MySQL or PostGIS?</td><td style="padding:10px;">PostGIS has far more functions, raster and the geography type; MySQL is simpler</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use PostGIS for serious spatial work; use MySQL when the project already runs on it.</p>
</div>
HTML;
echo $topic_9_15;
?>