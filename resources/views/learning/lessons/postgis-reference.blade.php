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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Enable PostGIS extension once</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create table with geom &amp; SRID</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add a GiST spatial index</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Load data with loading tool</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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