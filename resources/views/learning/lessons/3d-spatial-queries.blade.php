<?php
// Topic 12.14: 3D Spatial Queries
$topic_12_14 = <<<'HTML'
<p>
    3D spatial queries analyze relationships between objects using their X, Y, and Z coordinates, such as line-of-sight or volume intersections.
    While 2D GIS asks "what is near here," 3D GIS asks "what can I see from here" or "how much airspace does this building block."
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write queries for 3D intersection and distance</li>
    <li>Perform line-of-sight analysis</li>
    <li>Filter features by height (Z)</li>
</ul>

<h3>Visual Guide: 3D Query Types</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Height Filter</div>
        <div class="gx-body">Find buildings &gt; 50m</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Volume Intersect</div>
        <div class="gx-body">Flight path vs building</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Line of Sight</div>
        <div class="gx-body">Can A see B?</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Shadow Analysis</div>
        <div class="gx-body">Sun angle vs geometry</div>
    </div>
</div>
<div class="gx-caption">
    Filter &rarr; Intersect &rarr; Sight &rarr; Shadow
</div>

<h3>Common Query Examples</h3>
<ul>
    <li><strong>Height Filtering:</strong> <code>SELECT * FROM buildings WHERE height > 50;</code></li>
    <li><strong>3D Intersection:</strong> PostGIS functions like <code>ST_3DIntersects</code> test if two 3D geometries share space (e.g., checking if a proposed drone corridor clips a building).</li>
    <li><strong>3D Distance:</strong> <code>ST_3DDistance</code> calculates the true straight-line distance between two objects, factoring in elevation difference.</li>
    <li><strong>Line of Sight:</strong> Often handled in the client (Cesium) using ray-casting against the 3D Tileset, checking what geometry intersects the ray between the camera and the target.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> True 3D intersection queries can be slow. Pre-filter with standard 2D bounding boxes (<code>&amp;&amp;</code> operator) before running <code>ST_3DIntersects</code>.</p>
</div>
HTML;

echo $topic_12_14;
?>