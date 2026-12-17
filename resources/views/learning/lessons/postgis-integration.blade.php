<?php
// Topic 11.6: PostGIS Integration
$topic_11_6 = <<<'HTML'
<p>
    GeoServer can publish PostGIS tables directly, so the database stays the single source of truth.
    GeoServer reads the table on every request, so a change in the database shows up in the map without any republishing.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Create a PostGIS store</li>
    <li>Prepare a table for publishing</li>
    <li>Use an SQL view layer</li>
</ul>

<h3>Visual Guide: From Table to Service</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">PostGIS</div>
        <div class="gx-body">Tables + geometry</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Store</div>
        <div class="gx-body">Connection settings</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Layer</div>
        <div class="gx-body">Table or SQL view</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Service</div>
        <div class="gx-body">WMS / WFS</div>
    </div>
</div>
<div class="gx-caption">
    PostGIS &rarr; Store &rarr; Layer &rarr; Service
</div>

<h3>Store connection settings</h3>
<p>A PostGIS store needs only the connection details of the database, ideally with a dedicated user that can read the tables.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    dbtype postgis<br>
    host localhost<br>
    port 5432<br>
    database city<br>
    schema public<br>
    user gis_reader<br>
    password *******
</div>

<h3>Good practice</h3>
<ul>
    <li>Give every table a primary key (stable IDs and WFS-T editing) and a GiST index on the geometry: <code>CREATE INDEX wards_geom_idx ON wards USING GIST (geom);</code></li>
    <li>Use a dedicated read-only user unless editing is needed, and sensible connection pool values.</li>
    <li>An SQL view layer is defined by a SELECT query, so no new table is needed; layers update live unless tiles are cached.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Create the spatial index before publishing a large table.</p>
</div>
HTML;

echo $topic_11_6;
?>