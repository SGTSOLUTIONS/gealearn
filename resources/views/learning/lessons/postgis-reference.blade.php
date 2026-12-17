<?php
// Topic 15.9: PostGIS Reference
$topic_15_9 = <<<'HTML'
<p>
    PostGIS adds spatial types, functions and indexes to PostgreSQL, turning it into a powerful spatial database.
    Every geometry stores an EPSG SRID and relies on a GIST index to make spatial queries fast.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Enable PostGIS</li>
    <li>Tell geometry from geography</li>
    <li>Know why indexes matter</li>
</ul>

<h3>Visual Guide: Setting Up a Spatial Table</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Enable PostGIS extension once</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Create table with geom &amp; SRID</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Add a GiST spatial index</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Load data with loading tool</div>
    </div>
</div>
<div class="gx-caption">
    Enable &rarr; Create &rarr; Index &rarr; Load &rarr; Query
</div>

<h3>Main PostGIS ideas</h3>
<ul>
    <li><code>geometry</code> stores flat shapes in any SRID, whereas <code>geography</code> models shapes on the globe with results in metres.</li>
    <li><strong>Version checks:</strong> Check the install with the full version function, and list coordinate systems in the <code>spatial_ref_sys</code> table.</li>
    <li><strong>Transform vs SetSRID:</strong> <code>ST_Transform</code> converts coordinates to a new SRID, while <code>ST_SetSRID</code> only changes the metadata label.</li>
</ul>

<h3>Loading tools & Choosing the type</h3>
<ul>
    <li><strong>Loading tools:</strong> <code>shp2pgsql</code> and <code>raster2pgsql</code> load shapefiles and rasters into a table. They produce SQL that can be run in the database.</li>
    <li><strong>Programs that connect:</strong> QGIS, GeoServer, GeoPandas and <code>ogr2ogr</code> all connect directly to PostGIS. One database can serve all of them.</li>
    <li><strong>Choosing the type:</strong> Use <code>geometry</code> for projected data and <code>geography</code> for global distances in metres. Geography is simpler but has fewer functions.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use ST_Transform to change SRID; ST_SetSRID only labels the data and does not move it.</p>
</div>
HTML;

echo $topic_15_9;
?>