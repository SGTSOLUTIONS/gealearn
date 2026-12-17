<?php
// Topic 9.24: Importing GIS Data into PostGIS
$topic_9_24 = <<<'HTML'
<p>GIS data can be imported into PostGIS with GUI tools (QGIS DB Manager, pgAdmin) or command-line tools (shp2pgsql, ogr2ogr, COPY). Always match the SRID, geometry type and column names before loading.</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose an import tool</li>
    <li>Load a shapefile</li>
    <li>Load GeoJSON or CSV</li>
    <li>Avoid SRID and geometry-type errors</li>
</ul>

<h3>Visual Guide: Import routes</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Shapefile</div>
        <div class="gx-body">shp2pgsql or QGIS.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">GeoJSON</div>
        <div class="gx-body">ogr2ogr.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">CSV with lon/lat</div>
        <div class="gx-body">COPY + ST_MakePoint.</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">PostGIS table</div>
        <div class="gx-body">Ready for spatial SQL.</div>
    </div>
</div>

<h3>SQL Query</h3>
<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:12px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">-- import_notes.sql</div>
    <div style="color:#6a9955;">-- shapefile to SQL, then load:</div>
    <div>shp2pgsql -s 4326 -I wards.shp public.wards | psql -d gisdb</div>
    <div style="margin-top:6px; color:#6a9955;">-- GeoJSON with ogr2ogr:</div>
    <div>ogr2ogr -f PostgreSQL PG:"dbname=gisdb" wards.geojson -nln wards</div>
</div>

<h3>Import notes</h3>
<ul>
    <li>Use <code>-s</code> to set the source SRID and <code>-I</code> to create a spatial index with shp2pgsql.</li>
    <li>Match the target table’s geometry type and SRID before import.</li>
    <li>For CSV with lon/lat, load the text columns first, then build geometry with <code>ST_SetSRID(ST_MakePoint(lon, lat), 4326)</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Import a small sample first and run a spatial query to confirm the SRID and geometry type are correct.</p>
</div>
HTML;
echo $topic_9_24;
?>