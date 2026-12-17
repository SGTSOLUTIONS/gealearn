<?php
// Topic 15.19: Spatial SQL Reference
$topic_15_19 = <<<'HTML'
<p>
    Spatial SQL extends standard SQL with functions to query, manipulate, and analyze geometric data in a spatial database.
    It is the standard way to interact with PostGIS, allowing you to filter, transform, and join data based on location.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write basic SELECT queries with spatial filters</li>
    <li>Use spatial relationship functions (ST_Intersects, ST_Within)</li>
    <li>Perform spatial joins and measurements</li>
</ul>

<h3>Visual Guide: Querying Spatial Data</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Select</div>
        <div class="gx-body">Choose your columns</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Join</div>
        <div class="gx-body">Link tables by ID or Location</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Filter</div>
        <div class="gx-body">ST_Intersects or BBox</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Measure</div>
        <div class="gx-body">Calculate area or distance</div>
    </div>
</div>
<div class="gx-caption">
    Select &rarr; Join &rarr; Filter &rarr; Measure
</div>

<h3>Key Spatial Functions</h3>
<ul>
    <li><strong>ST_Intersects(A, B):</strong> Returns true if geometries A and B share any space.</li>
    <li><strong>ST_Contains(A, B):</strong> Returns true if geometry A completely contains B.</li>
    <li><strong>ST_Distance(A, B):</strong> Returns the shortest distance between two geometries.</li>
    <li><strong>ST_Buffer(A, radius):</strong> Creates a polygon around geometry A at a given distance.</li>
    <li><strong>ST_Area(A):</strong> Returns the area of a polygon.</li>
</ul>

<h3>Writing Spatial Queries</h3>
<ul>
    <li><strong>Spatial Filter:</strong> <code>SELECT * FROM parcels WHERE ST_Intersects(geom, ST_MakeEnvelope(78.0, 20.0, 79.0, 21.0, 4326));</code></li>
    <li><strong>Spatial Join:</strong> <code>SELECT w.name, SUM(p.area) FROM wards w JOIN parcels p ON ST_Intersects(w.geom, p.geom) GROUP BY w.name;</code></li>
    <li><strong>Bounding Box Operator:</strong> The <code>&amp;&amp;</code> operator uses the spatial index for fast filtering before running precise functions: <code>WHERE geom &amp;&amp; ST_MakeEnvelope(...)</code>.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always use the bounding box operator (<code>&amp;&amp;</code>) alongside exact spatial functions like <code>ST_Intersects</code> to ensure the database uses the GiST index for speed.</p>
</div>
HTML;

echo $topic_15_19;
?>