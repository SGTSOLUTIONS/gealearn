<?php
// Topic 14.5: Spatial Database Implementation
$topic_14_5 = <<<'HTML'
<p>
    Implementation turns the schema into a working spatial database.
    PostgreSQL + PostGIS is the standard open-source choice for spatial data. Create the database (such as gisdb), then enable the PostGIS extension.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Set up PostgreSQL and enable the PostGIS extension</li>
    <li>Define tables with constraints and GIST spatial indexes</li>
    <li>Verify loaded geometries and configure role-based access</li>
</ul>

<h3>Visual Guide: Spatial Database Set-Up</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Create DB</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Create gisdb &amp; enable PostGIS</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Build Tables</div>
        <div style="padding: 6px; background: #fff; flex: 1;">parcels, owners, tax with keys &amp; SRID</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Spatial Index</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Add GIST indexes on geom columns</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Load &amp; Verify</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check counts, SRIDs &amp; DB roles</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Create DB &rarr; Tables &rarr; Index &rarr; Verify
</div>

<h3>Implementation Steps</h3>
<ul>
    <li><strong>Tables and constraints:</strong> Create tables with constraints: primary keys, <code>NOT NULL</code> and foreign keys, with explicit geometry types and SRIDs.</li>
    <li><strong>Spatial indexing:</strong> Add a spatial index (GIST) on every geometry column so spatial filters and joins run rapidly.</li>
    <li><strong>Data verification and roles:</strong> Load sample data and check counts, SRIDs and geometry validity. Create database roles for admins, editors and read-only users.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Script the database set-up so you can rebuild it on any server in minutes.</p>
</div>
HTML;

echo $topic_14_5;
?>