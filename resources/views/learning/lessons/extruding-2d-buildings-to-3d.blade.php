<?php
// Topic 12.9: Extruding Building Footprints
$topic_12_9 = <<<'HTML'
<p>
    Extrusion turns a 2D footprint polygon into a 3D block by pushing it upward by a height value.
    A footprint is a flat polygon with an attribute for height or number of floors. Extrusion lifts it to that height and adds walls and a roof, which gives a quick LOD1 building.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain footprint extrusion into LOD1 blocks</li>
    <li>Estimate building height from floor counts</li>
    <li>Extrude polygons in Cesium, QGIS and PostGIS</li>
</ul>

<h3>Visual Guide: Footprint Extrusion Workflow</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 2D Footprint</div>
        <div class="gx-body">Closed polygon (floors = 5)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Height Value</div>
        <div class="gx-body">floors &times; 3 m = 15 m</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Extrude Upward</div>
        <div class="gx-body">Adds walls and flat roof</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 3D Prism</div>
        <div class="gx-body">LOD1 building block</div>
    </div>
</div>
<div class="gx-caption">
    Footprint &rarr; Height Value &rarr; Extrude &rarr; 3D Prism
</div>

<h3>Height values & Quality checks</h3>
<ul>
    <li><strong>Height values:</strong> If only floors are known, estimate the height as floors times about 3 m. Real heights from LiDAR or surveys are better, so note which kind your data uses.</li>
    <li><strong>How to do it:</strong> In Cesium, a polygon entity has a height and an extrudedHeight. In QGIS you can use the 3D map view with an extrusion setting, and PostGIS has ST_Extrude.</li>
    <li><strong>Quality checks:</strong> Check that footprints are valid and closed, with no overlaps, and that heights are in the same unit as the ground. Sort out buildings on slopes by using the lowest ground height.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Handle missing heights early. Fill them with a clear rule and mark them so users know they are estimates.</p>
</div>
HTML;

echo $topic_12_9;
?>