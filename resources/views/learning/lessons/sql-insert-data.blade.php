<?php
// Topic 9.9: SQL Insert Data
$topic_9_9 = <<<'HTML'
<p>INSERT adds new rows to a table. You can insert one row at a time or several rows at once, and you can use functions to insert spatial geometries from text or coordinates.</p>

<h3>Learning goals</h3>
<ul>
    <li>Write an INSERT statement</li>
    <li>Insert several rows</li>
    <li>Insert a geometry</li>
    <li>Load whole files</li>
</ul>

<h3>Visual Guide: One statement, one new row</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">INSERT INTO</div>
        <div class="gx-body">wards (name, pop, geom)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Values</div>
        <div class="gx-body">'Ward A', 5400, a polygon.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">New row</div>
        <div class="gx-body">Appears in the table.</div>
    </div>
</div>

<div class="gx-caption">
    &larr; geometry is written as WKT text &rarr;
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- insert.sql</div>
    <div><span style="color:#569cd6;">INSERT INTO</span> wards (name, pop, geom)</div>
    <div><span style="color:#569cd6;">VALUES</span> (<span style="color:#ce9178;">'Ward A'</span>, <span style="color:#b5cea8;">5400</span>,</div>
    <div><span style="color:#dcdcaa;">ST_GeomFromText</span>(</div>
    <div><span style="color:#ce9178;">'POLYGON((0 0,4 0,4 3,0 3,0 0))'</span>, <span style="color:#b5cea8;">4326</span>);</div>
</div>

<h3>Insert recipes</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Need</th>
            <th style="padding:10px; text-align:left;">How</th>
        </tr>
        <tr><td style="padding:10px;">Several rows</td><td style="padding:10px;">Give several value groups separated by commas</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">From another table</td><td style="padding:10px;"><code>INSERT INTO a SELECT ... FROM b;</code></td></tr>
        <tr><td style="padding:10px;">A point from lon/lat</td><td style="padding:10px;"><code>ST_SetSRID(ST_MakePoint(lon, lat), 4326)</code></td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Whole files</td><td style="padding:10px;">COPY or \copy for CSV; ogr2ogr or shp2pgsql for GIS files</td></tr>
    </table>
</div>

<h3>Good to know</h3>
<ul>
    <li>Geometry is written as WKT text. Use single quotes for text values; double quotes only for names.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Wrap many inserts in one transaction (BEGIN ... COMMIT) for speed and safety.</p>
</div>
HTML;
echo $topic_9_9;
?>