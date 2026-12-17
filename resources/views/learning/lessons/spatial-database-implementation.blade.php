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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Create DB</div>
        <div class="gx-body">Create gisdb &amp; enable PostGIS</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Build Tables</div>
        <div class="gx-body">parcels, owners, tax with keys &amp; SRID</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Spatial Index</div>
        <div class="gx-body">Add GIST indexes on geom columns</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Load &amp; Verify</div>
        <div class="gx-body">Check counts, SRIDs &amp; DB roles</div>
    </div>
</div>
<div class="gx-caption">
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